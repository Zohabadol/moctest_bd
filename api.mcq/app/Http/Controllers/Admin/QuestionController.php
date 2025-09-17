<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\HttpResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\QuestionRequest;
use App\Services\Admin\QuestionService;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = QuestionService::getAllQuestion($request);
        return HttpResponseHelper::successResponse("Questionn list successfully", $data, 200);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(QuestionRequest $request)
    {
        //
        $data = QuestionService::createQuestion($request);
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
    public function update(QuestionRequest $request, string $id,)
    {
        $data = QuestionService::updateQuestion($request, $id);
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
