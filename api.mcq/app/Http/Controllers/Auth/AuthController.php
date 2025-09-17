<?php 
namespace App\Http\Controllers\Auth; 
use App\Helpers\HttpResponseHelper;
use App\Http\Controllers\Controller; 
use App\Services\Auth\AuthService; 
use Illuminate\Http\Request; 
class AuthController extends Controller
{

    // login
    public function login(Request $request)
    {
        $result = AuthService::login($request);
        return  HttpResponseHelper::successResponse("Login successfully complete", $result, 200);
    }
    // register 
    public function register(Request $request)
    {
        $result = AuthService::register($request);
        return  HttpResponseHelper::successResponse("Registrtion successfully complete", $result, 200);
    }
    public static function googleLogin()
    {
        $result = AuthService::googleLogin();
        
        if (isset($result['token'])) {
            return redirect("https://mocktestbd.com/auth/google-success?token={$result['token']}");
        }
        // return  HttpResponseHelper::successResponse("Login successfully complete", $result, 200);
    }
    /** forgot */
    public function forgot(Request $request)
    {
        $data = AuthService::forgot($request);
        return HttpResponseHelper::successResponse("Mail sent successfully.", $data, 200);
    }
   

    /** forgot_code_check */
    public function forgot_code_check(Request $request)
    {
        $data = AuthService::EmailForgotCodeCheck($request);
        return HttpResponseHelper::successResponse("Code verified successfully", $data, 200);
    }
    
    /** forgot_password_update */
    public function forgot_password_update(Request $request)
    {
        $data = AuthService::ForgotPasswordUpdate($request);
        return HttpResponseHelper::successResponse("Password Updated.", $data, 200);
    }

    /** password reset */
    public function password_reset(Request $request)
    {
        $data = AuthService::PasswordReset($request);
        return HttpResponseHelper::successResponse("Password reset successfully.", $data, 200);
    }
    /** profile */
    public function profile()
    {
        $data = AuthService::profile();
        return HttpResponseHelper::successResponse("User Profile.", $data, 200);
    }
    /** update_profile */
    public function update_profile(Request $request)
    {
        $data = AuthService::update_profile($request);
        return HttpResponseHelper::successResponse("User Profile updated.", $data, 200);
    }
     /** show user list */
     public function userList()
     {
         $data = AuthService::userList();
         return HttpResponseHelper::successResponse("User List successfully.", $data, 200);
     }
     /** show user list */
     public function showUserList($id)
     {
         $data = AuthService::showUserList($id);
         return HttpResponseHelper::successResponse("User List successfully.", $data, 200);
     }
}
