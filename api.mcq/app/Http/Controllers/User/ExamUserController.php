<?php

namespace App\Http\Controllers\User;

use App\Helpers\HttpResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\User\ExamUserService;
use Illuminate\Http\Request;

class ExamUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = ExamUserService::getAllExam();
        return HttpResponseHelper::successResponse("Exam list successfully", $data, 200);
    }
    /**
     * Store a newly created resource in storage.
      
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = ExamUserService::showExam($id);
        return HttpResponseHelper::successResponse("Exam details successfully", $data, 200);
    }
     
}
