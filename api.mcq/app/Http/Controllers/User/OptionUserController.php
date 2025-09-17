<?php

namespace App\Http\Controllers\User;

use App\Helpers\HttpResponseHelper;
use App\Http\Controllers\Controller; 
use App\Services\User\OptionUserService; 

class OptionUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = OptionUserService::getAllOption();
        return HttpResponseHelper::successResponse("option list successfully", $data, 200);
    }
    
    public function show(string $id)
    {
        $data = OptionUserService::showQuestion($id);
        return HttpResponseHelper::successResponse("Question details successfully", $data, 200);
    }
     
}
