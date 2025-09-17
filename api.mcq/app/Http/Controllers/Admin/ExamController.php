<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\HttpResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\Admin\ExamService;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = ExamService::getAllExam($request);
        return HttpResponseHelper::successResponse("Exam list successfully", $data, 200);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store( Request $request)
    {
        $data = ExamService::createExam($request);
        return HttpResponseHelper::successResponse("Exam create successfully", $data, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = ExamService::showExam($id);
        return HttpResponseHelper::successResponse("Exam details successfully", $data, 200);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id,)
    {
        $data = ExamService::updateExam($request, $id);
        return HttpResponseHelper::successResponse("Exam update successfully", $data, 200);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data =ExamService::destroyExam($id);
        return HttpResponseHelper::successResponse("Exam delete successfully", $data, 200);
    }
}
