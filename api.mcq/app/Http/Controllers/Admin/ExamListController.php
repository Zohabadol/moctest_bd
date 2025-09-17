<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\HttpResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\Admin\ExamListService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExamListController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = ExamListService::getAllExamList($request);
        return HttpResponseHelper::successResponse("examList   successfully", $data, 200);
    }

     
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        
        $data = ExamListService::createExamList($request);
        return HttpResponseHelper::successResponse("ExamList create successfully", $data, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $data = ExamListService::showExamList($id);
        return HttpResponseHelper::successResponse("ExamList details successfully", $data, 200);
    }

    
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,string $id,)
    {
        //  $data = ExamListService::update($request, $id);
        // return HttpResponseHelper::successResponse("Category update successfully", $data, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //   $categoryDestroy = ExamListService::destroyCategory($id);
        //   return HttpResponseHelper::successResponse("Category delete successfully", $categoryDestroy, 200);
    }
    /**
     * exam ranking and score 
     */
    public function getExamResult( $exam_id) 
    {
       
          $categoryDestroy = ExamListService::getExamResult($exam_id);
          return HttpResponseHelper::successResponse("user exam result successfully", $categoryDestroy, 200);
    }
    public function getExamRanking( $exam_id) 
    {
       
          $categoryDestroy = ExamListService::getExamRankingSore($exam_id);
          return HttpResponseHelper::successResponse("user exam result successfully", $categoryDestroy, 200);
    }
}
