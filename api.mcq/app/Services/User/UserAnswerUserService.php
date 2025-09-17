<?php

namespace App\Services\User;

use App\Helpers\HttpResponseHelper;
use App\Models\Answer;
use App\Models\Exam;
use App\Models\ExamList;
use App\Models\Option;
use App\Models\Question;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserAnswerUserService
{
    public static function getAllUserAnswer()
    {
        try {
            $query = Answer::query();
            $answer =  $query->with(['question.option'])->get();

            return $answer;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    public static function createUserAnswer($request)
    {
        try {
            $userInfo =  Auth::user();
            $existingSubmission = Answer::where('user_id', $userInfo->id)
                ->where('exam_id',  $request->exam_id)
                ->exists();
            // if ($existingSubmission) {
            //     return HttpResponseHelper::errorResponse(["You have already submitted this exam."], 500);
            // }
            // create user exam list where set user id and exam id  
            Answer::where('user_id', $userInfo->id)
            ->where('exam_id', $request->exam_id)
            ->delete();
            $userAnswers = [];
            foreach ($request->answers as $answer) {
                // $option = Option::find($answer['option_id']); 
                $userAnswers[] = [
                    'user_id' => $userInfo->id,
                    'exam_id' => $request->exam_id,
                    'question_id' => $answer['question_id'],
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
            // $user = Auth::user(); // Assuming authentication is implemented
            // UserExamResult::updateOrCreate(
            //     ['user_id' => $user->id, 'exam_id' => $exam_id],
            //     ['score' => $score]
            // );

            return [
                'exam_id' => $exam_id,
                'total_questions' => count($answers),
                'correct_answers' => $correct_answers,
                'wrong_answers' => $wrong_answers,
                'score' => $score,
                'result' => $score >= ($total_mark * 0.5) ? 'Pass' : 'Fail',
                'ranking' => $userRank,
                'time_taken' => $completed_at,
                'userInfo' => $userInfo
                // 50% pass criteria
            ];
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    public static function showQuestion($request) {}
    public static function getExamAttempt()
    {
        try {
            $userInfo = Auth::user();
            // find exam list 
            $examList = ExamList::where('user_id', $userInfo->id)->get();
            // find howw many exam user  attend 
            $countExam = $examList->count();
            // sum of total exam score 
            $totalScore = ExamList::where('user_id',  $userInfo->id)->sum('score');
            $totalTime = ExamList::where('user_id',  $userInfo->id)->sum('completed_at');
            
            // find averageScore 
           $averageScore = ($countExam > 0) ? round($totalScore / $countExam, 2) : 0;

            //  find exam result 
            $userRankings = [];
            $userId =  $userInfo->id;
            $examIds  = $examList;
            foreach ($examList as $exam) {
                $examIds[] = $exam->exam_id; // Add each exam_id to the array
            }
            foreach ($examIds as $examId) {
                // Fetch all participants for this exam, ordered by score and submission time
                $rankings = ExamList::where('exam_id', $examId)
                    ->orderByDesc('score')
                    ->orderBy('completed_at')
                    ->get();
                $rank = 1;
                $userRank = null;
                foreach ($rankings as $index => $ranking) {
                    // If the score is lower than the previous user, update the rank
                    if ($index > 0 && $ranking->score < $rankings[$index - 1]->score) {
                        $rank = $index + 1;
                    }
                    // If this is the target user, store their rank
                    if ($ranking->user_id == $userId) {
                        $userRank = $rank;
                        break;
                    }
                }
                if ($userRank !== null) {
                    $userRankings[] = [
                        'exam_id' => $examId,
                        'rank' => $userRank
                    ];
                }
            }
            // Return JSON response
            if (!$examList) {
                return HttpResponseHelper::errorResponse(["No exam attempt found."], 404);
            }
            return  [
                'countExam' => $countExam,
                'timeSpent' =>  $totalTime ,
                'totalScore' => $totalScore,
                'averageScore' => $averageScore,
                'userInfo' => $userInfo,
                'userRankings' => $userRankings, // Array of user ranks for each exam, keyed by exam_id
                // get all exams the user participated in
            ];
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
}
