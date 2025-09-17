<?php

namespace App\Services\Auth;

use App\Helpers\HttpResponseHelper;
use App\Helpers\ImageHelpers;
use App\Helpers\RandomNumberGenerator;
use App\Models\User;
use App\Traits\Auth\ForgotTrait;
use App\Traits\Auth\LoginTraits;
use App\Traits\Auth\PasswordResetTrait;
use App\Traits\Auth\RegisterTraits;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use App\Mail\ForgotPasswordCodeSend;

class AuthService
{
    use LoginTraits, RegisterTraits, ForgotTrait, PasswordResetTrait;
    /* login */
    public static function login($request)
    {
        try {
            /* check exist email */
            $credentials = $request->only('email', 'password');
            $existCredintial = User::where('email', $request->email)->first();

            $instance = new self();
            $instance->EmailPasswordCheck($request, $existCredintial);

            $token = auth()->claims([
                'id' => $existCredintial->id,
                'name' => $existCredintial->name,
                'role' => $existCredintial->role,
            ])->attempt($credentials);

            AuthService::createNewToken($token);

            // Return user data an token
            return [
                'token' => $token,
                'user' => $existCredintial
            ];
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 501);
        }
    }
      /** image upload */
      public static function ImageUpload(UploadedFile $file)
      {
          $storagePath = 'images/users';
          $fileName = time() . '.' . $file->getClientOriginalExtension();
          $image = ImageHelpers::resizeImage($file);
          $path = ImageHelpers::saveImage($image, $storagePath, $fileName);
          return $path;
      }
  

    /* store resoruce documents */
    public static function storeDocument($request)
    {
        return array(
            "name" => $request->name,
            'email' => $request->email,
            // "phone" => $request->phone,
            "password" => $request->password
        );
    }
    //    register 
    public static function register($request)
    {
        try {
            if (User::where('email', $request->email)->exists()) {
                return HttpResponseHelper::errorResponse(['Email already exists'], 409);
                  }
            /** Create the user */
            $userData = self::storeDocument($request);
            // password  hash 
            $userData['password'] = Hash::make($request->password);
            $user =  User::create($userData);
            return $user;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 501);
        }
    }
    
  
    //    google login system 
    public static function googleLogin()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
            $user = User::where('email', $googleUser->email)->first();
            if (!$user) {
                $user = User::create(['name' => $googleUser->name, 'email' => $googleUser->email, 'password' => " \Hash::make(rand(100000,999999))"]);
            }
            $token = Auth::login($user);
            // Return token and user data
            // return response()->json();
            $response_data = [
                'token' => $token,
                'token_type' => 'Bearer',
                'expires_in' => auth()->factory()->getTTL() * 60 * 60 * 60,
                'user' => $user,
            ];
            return $response_data;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 501);
        }
    }
    /* create token generate exp date */
    public static function createNewToken($token)
    {
        $response_data = [
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 3660,
        ];
        return $response_data;
    }
      /** fogot password */
      public static function forgot($request)
      {
          /** register traits call */
         
          $instance = new self();
          $instance->isEmailExist($request->email);
          $userInfo = $instance->userInfo($request->email);
          $code = RandomNumberGenerator::fourDigitRandomNumberGenerator();
  
          /** forgot code store in user table */
          $user = User::find($userInfo->id);
          $user->forgot_code = $code;
          $user->save();
  
          /** mial data pass*/
          $data = [
              'user' => $userInfo,
              'code' => $code,
          ];
          Mail::to($request->email)->send(new ForgotPasswordCodeSend($data));
          return $userInfo;
      }
  
      /** forgot code check */
      public static function EmailForgotCodeCheck($request)
      {
          /** register traits call */
          $instance = new self();
          return $instance->isEmailForgotCodeCheck($request);
      }
  
      /** forgot password update */
      public static function ForgotPasswordUpdate($request)
      {
          /** register traits call */
          $instance = new self();
          $data = $instance->userInfo($request->email);
        //   $instance->isEmailForgotCodeCheck($request);
  
          /** password update */
          $data = User::find($data->id);
          $data->password = Hash::make($request->password);
          $data->save();
          return $data;
      }
  
      /** password reset */
      public static function PasswordReset($request)
      {
          $user = User::find(Auth::id());
          /** register traits call */
          $instance = new self();
          $instance->IsCurrentPasswordCheck($request, $user);
          $instance->IsSamePasswordChek($request, $user);
          /** update password */
          $user->password = Hash::make($request->new_password);
          $user->save();
          return $user;
      }
  
     /* profile */
     public static function profile()
     {
         return Auth::user();
     }
      /* update_profile */
    public static function update_profile($request)
    { 
        try{
            $update = User::find(Auth::id());
            $update->name = $request->name;
            $update->email = $request->email;
            $update->phone = $request->phone; 
            $update->role = $request->role; 
            $update->designation = $request->designation; 
            if ($request->profile_pic) {
                $update->profile_pic = self::ImageUpload($request->profile_pic);
            } else {
                $update->profile_pic = $update->profile_pic;
            }
            return $update->save();

        }catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 501);
        } 
      
    }
    // user list show 
    public static function userList()
    {
        try {
             $user = User::all();
            return $user;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 501);
        }
    }
    
    // user single list show 
    public static function showUserList($id)
    {
        try {
             $user = User::with('exam_list.exam')->find($id);
            return $user;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 501);
        }
    }

}
