<?php

namespace App\Traits\Auth;

use App\Models\User;
use App\Helpers\HttpResponseHelper;

trait ForgotTrait
{
    /** is check email */
    public function isEmailExist($email)
    {
        /** isEmailExist */
        $isEmailExist = User::where('email', $email)->first();
        if (!$isEmailExist) {
            $errorArray = ['This email is not registered. Please check and try again.'];
            return HttpResponseHelper::errorResponse($errorArray, 409);
        } else {
            return $isEmailExist;
        }
    }

    /** is check phone */
    public function userInfo($email)
    {
        $isEmailExist = User::where('email', $email)->first();
        if (!$isEmailExist) {
            $errorArray = ['This email is not registered. Please check and try again.'];
            return HttpResponseHelper::errorResponse($errorArray, 409);
        } else {
            return $isEmailExist;
        }
    }

    /** forgot code check */
    public function isEmailForgotCodeCheck($request)
    {
        $isExistEmailForgotCode = User::where('email', $request->email)->where('forgot_code', $request->forgot_code)->first();
        if (!$isExistEmailForgotCode) {
            $errorArray = ['The provided email or forgot code is incorrect. Please double-check your entries and try again.'];
            return HttpResponseHelper::errorResponse($errorArray, 409);
        } else {
            return $isExistEmailForgotCode;
        }
    }
}
