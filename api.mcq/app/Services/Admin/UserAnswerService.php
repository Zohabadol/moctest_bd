<?php

namespace App\Services\Admin;

use App\Helpers\HttpResponseHelper;
use App\Models\Answer;
use App\Models\ExamList;
use App\Models\Option;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserAnswerService
{
    public static function getAllUserAnswer()
    {
        try {
            // $query = Answer::query();
            // $answer =  $query->with(['question'])->get();

            $query = Answer::query();
            $answer =  $query->with(['question.option'])->get();
            return $answer;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // store all product added 
    public static function storeDocument($request)
    {

        return array(
            "user_id" => $request->user_id,
            "question_id" => $request->question_id,
            "option_id" => $request->option_id,
            "selected_option" => $request->selected_option,
            "exam_id" => $request->exam_id,
        );
    }
    // store question 
    public static function createUserAnswer($request)
    {
        try {


            $userInfo =  Auth::user();
            $existingSubmission = Answer::where('user_id', $userInfo->id)
                ->where('exam_id',  $userInfo->id)
                ->exists();
            if ($existingSubmission) {
                return HttpResponseHelper::errorResponse(["You have already submitted this exam."], 500);
            }
            // create user exam list where set user id and exam id 


            $userAnswers = [];
            foreach ($request->answers as $answer) {
                // $option = Option::find($answer['option_id']); 
                $userAnswers[] = [
                    'user_id' => $userInfo->id,
                    'exam_id' => $request->exam_id,
                    'question_id' => $answer['question_id'],
                    // 'option_id' => $answer['option_id'],
                    'selected_option' => $answer['selected_option'],
                ];
            }
            Answer::insert($userAnswers);
            $exam_id = $request->exam_id;
            $total_mark = $request->total_mark;
            $answers = $request->answers;
            $completed_at = $request->completed_at;
            $correct_answers = 0;
            $wrong_answers = 0;

            foreach ($answers as $answer) {
                $question_id = $answer['question_id'];
                $selected_option = $answer['selected_option'];

                // Check if selected option is correct
                $is_correct = Option::where('option_id', $selected_option)
                    ->where('question_id', $question_id)
                    ->where('is_correct', 1)
                    ->exists();

                if ($is_correct) {
                    $correct_answers++;
                } else {
                    $wrong_answers++;
                }
            }

            // Calculate score (Example: each question carries equal marks)
            $score = ($correct_answers / count($answers)) * $total_mark;
            ExamList::updateOrCreate(
                ['user_id' => $userInfo->id, 'exam_id' => $exam_id],
                ['score' => $score, 'completed_at' => $completed_at]
            );
            // Get rankings
            $rankings = ExamList::where('exam_id', $exam_id)
                ->orderByDesc('score')
                ->orderBy('completed_at') // If scores are the same, rank by submission time
                ->get();

            // Assign ranks
            $rank = 1;
            $userRank = null;
            foreach ($rankings as $key => $ranking) {
                if ($key > 0 && $ranking->score < $rankings[$key - 1]->score) {
                    $rank = $key + 1;
                }
                if ($ranking->user_id === $userInfo->id) {
                    $userRank = $rank;
                }
            }
            // Store user result
            $user = Auth::user(); // Assuming authentication is implemented
            

            return [
                'exam_id' => $exam_id,
                'total_questions' => count($answers),
                'correct_answers' => $correct_answers,
                'wrong_answers' => $wrong_answers,
                'score' => $score,
                'result' => $score >= ($total_mark * 0.5) ? 'Pass' : 'Fail' ,
                'ranking' => $userRank,
                'time_taken' => $completed_at,
                // 50% pass criteria
            ]; 
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    public static function showQuestion($request) {}
}
