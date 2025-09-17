<?php

namespace App\Traits\Auth;

use App\Helpers\HttpResponseHelper;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

trait RegisterTraits
{
    /** is check email */
    public function checkEmail($email)
    {
        /** isEmailExist */
        $isEmailExist = User::where('email', $email)->first();
        if ($isEmailExist) {
            $errorArray = ['This email address already exists.'];
            return HttpResponseHelper::errorResponse($errorArray, 409);
        }
    }

}
