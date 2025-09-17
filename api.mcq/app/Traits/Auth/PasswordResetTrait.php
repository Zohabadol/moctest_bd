<?php

namespace App\Traits\Auth;

use App\Helpers\HttpResponseHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

trait PasswordResetTrait
{
    /** check current password */
    public function IsCurrentPasswordCheck($request, $user)
    {
        if (!Hash::check($request->password, $user->password)) {
            $errorArray = ['The provided password does not match your current password.'];
            return HttpResponseHelper::errorResponse($errorArray, 401); // Unauthorized
        }
        return true;
    }

    /** Check email and password */
    public function IsSamePasswordChek($request, $user)
    {
        if (Hash::check($request->new_password, $user->password)) {
            $errorArray = ['Your new password must be different from your current password. Please try a new password.'];
            return HttpResponseHelper::errorResponse($errorArray, 401); // Unauthorized
        }
        return true;
    }
}
