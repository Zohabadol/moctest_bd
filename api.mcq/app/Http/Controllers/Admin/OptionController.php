<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\HttpResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\OptionRequest;
use App\Services\Admin\OptionService;

class OptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = OptionService::getAllOption();
        return HttpResponseHelper::successResponse("option list successfully", $data, 200);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(OptionRequest $request)
    {
        $data = OptionService::createOption($request);
        return HttpResponseHelper::successResponse("option create successfully", $data, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = OptionService::showQuestion($id);
        return HttpResponseHelper::successResponse("Question details successfully", $data, 200);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(OptionRequest $request, string $id,)
    {
        $data = OptionService::updateOption($request, $id);
        return HttpResponseHelper::successResponse("Question update successfully", $data, 200);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $QuestionDestroy = OptionService::destroyQuestion($id);
        return HttpResponseHelper::successResponse("Question delete successfully", $QuestionDestroy, 200);
    }
}
