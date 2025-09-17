<?php

namespace App\Http\Controllers\User;

use App\Helpers\HttpResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\QuestionRequest;
use App\Services\User\QuestionUserService;
use Illuminate\Http\Request;

class QuestionUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = QuestionUserService::getAllQuestion();
        return HttpResponseHelper::successResponse("Question list successfully", $data, 200);
    }
  
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $data = QuestionUserService::showQuestion($id);
        return HttpResponseHelper::successResponse("Question details successfully", $data, 200);
    }
 
}
