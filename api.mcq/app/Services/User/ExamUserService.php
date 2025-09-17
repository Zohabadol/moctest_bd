<?php

namespace App\Services\User;

use App\Helpers\HttpResponseHelper;
use App\Models\Exam;
use App\Models\ExamList;
use Illuminate\Support\Facades\Auth;

class ExamUserService
{
    public static function getAllExam()
    {
        try {
            // Fetch all categories from the database and return them
            $userInfo = Auth::user();
            // if (!$userInfo) {
            $exams =   Exam::with(['exam.option', 'category.parent'])->get();

            $formatted = $exams->map(function ($exam) {
                return [
                    'exam_id'         => $exam->exam_id,
                    'exam_name'       => $exam->exam_name,
                    'category_id'     => $exam->category_id,
                    'total_marks'     => $exam->total_marks,
                    'total_questions' => $exam->total_questions,
                    'thumbnail'       => $exam->thumbnail,
                    'duration'        => $exam->duration,
                    'status'          => $exam->status,
                    'created_at'      => $exam->created_at,
                    'updated_at'      => $exam->updated_at,
                    'category'        => $exam->category?->getRootParent(),
                    'exam'          => $exam->exam
                ];
            });
            return $formatted;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }


    // single option show 
    public static function showExam($id)
    {
        try {
             
            return Exam::with(['question.option'])->find($id);
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
}
