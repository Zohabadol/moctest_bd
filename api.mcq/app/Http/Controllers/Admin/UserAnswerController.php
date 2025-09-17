<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\HttpResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserAnswerRequest;
use App\Services\Admin\QuestionService;
use App\Services\Admin\UserAnswerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAnswerController extends Controller
{
      /**
     * Display a listing of the resource.
     */
    public function index( )
    {
        Auth::user();
        $data = UserAnswerService::getAllUserAnswer();
        return HttpResponseHelper::successResponse("Question answer list successfully", $data, 200);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(UserAnswerRequest $request)
    {
        //

        $data = UserAnswerService::createUserAnswer($request);
        return HttpResponseHelper::successResponse("Question create successfully", $data, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $data = QuestionService::showQuestion($id);
        return HttpResponseHelper::successResponse("Question details successfully", $data, 200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id,)
    {
        $data = QuestionService::update($request, $id);
        return HttpResponseHelper::successResponse("Question update successfully", $data, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $QuestionDestroy = QuestionService::destroyQuestion($id);
        return HttpResponseHelper::successResponse("Question delete successfully", $QuestionDestroy, 200);
    } 
}
