<?php

namespace App\Services\Admin;

use App\Helpers\HttpResponseHelper;
use App\Models\Answer;
use App\Models\Exam;
use App\Models\ExamList;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExamListService
{
    public static function getAllExamList()
    {
        try {
            // Fetch all categories from the database and return them
            $userInfo = Auth::user();
            $query = ExamList::where('user_id', $userInfo->id)->with('examName')->get();
            return $query;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // store all product added 
    public static function storeDocument($request)
    {

        return array(
            "user_id" => $request->user_id,
            "exam_id" => $request->exam_id,
            "score" => $request->score,
            "total_questions" => $request->total_questions,
            "completed_at" => $request->completed_at,
        );
    }
    // store option
    public static function createExamList($request)
    {
        try {
            return ExamList::create(self::storeDocument($request));
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // single option show 
    public static function showExamList($id)
    {
        try {
            $userInfo = Auth::user();
            $query = Answer::where('user_id', $userInfo->id)->with(['examName','question.option'])->get();
            // $answer =  ExamList::query()->with('examName')->find($id);
           return $query ;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // update option 
    public static function updateOption($request)
    {
        try {
            DB::transaction(function () use ($request) {
                foreach ($request->options as $item) {
                    Exam::where('option_id', $item['option_id'])
                        ->where('question_id', $request->question_id) // Ensure it's linked to the correct question
                        ->update(['option' => $item['option']]);
                }
            });
            return true;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // destroy question 
    public static function destroyQuestion($id)
    {
        try {
            $data =  Exam::findOrFail($id);
            return  $data->delete();
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // destroy question 
    public static function getExamResult($exam_id)
    {
        try {
            
             $userInfo = Auth::user();
             $examResult = ExamList::where('exam_id', $exam_id) 
             ->where('user_id', $userInfo->id)
             ->with('examName')
             ->first();
            return  $examResult ;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // destroy question 
    public static function getExamRankingSore($exam_id)
    {
        try {
            
             $userInfo = Auth::user();
             $rankings = ExamList::where('exam_id', $exam_id) 
             ->orderByDesc('score') 
             ->with('user:id,name,email')
             ->get(['user_id', 'score']);
             if ($rankings->isEmpty()) {
                return response()->json([
                    'message' => 'No rankings available for this exam',
                    'status' => false
                ], 404);
            }
            $rank = 1;
            $previousScore = null;
            foreach ($rankings as $index => $result) {
                if ($previousScore !== null && $result->score < $previousScore) {
                    $rank = $index + 1; // Adjust rank if score decreases
                }
                 // If the user matches the authenticated user, store their rank
            if ($result->user_id == $userInfo->id) {
                $userRank = $rank;
            }

            $result->rank = $rank;
            $previousScore = $result->score;
            }
    
            return  [
                'message' => 'Exam rankings fetched successfully',
                'status' => true,
                'exam_id' => $exam_id,
                'rankings' => $rankings->map(function ($item) {
                    return [
                        'user_id' => $item->user_id,
                        'name' => $item->user->name ?? 'Unknown',
                        'email' => $item->user->email ?? 'Unknown',
                        'score' => $item->score,
                        'rank' => $item->rank
                    ];
                }),
            'your_rank' => $userRank,
             'your_score' => optional($rankings->firstWhere('user_id', $userInfo->id))->score ?? 'Not Found'
            ] ;
          
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
}
