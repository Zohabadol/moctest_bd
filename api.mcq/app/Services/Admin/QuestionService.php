<?php

namespace App\Services\Admin;
use App\Helpers\HttpResponseHelper;
use App\Imports\QuestionImports;
use App\Models\Exam;
use App\Models\Option;
use App\Models\Question;
use Maatwebsite\Excel\Facades\Excel;
class QuestionService
{
    public static function getAllQuestion($request)
    {
        try {

            // Fetch all categories from the database and return them
            $query = Question::query();
            if ($request->has('exam_id')) {
                $query->where('exam_id', $request->input('exam_id'));
            }
            $categories = $query->with(['option', 'category'])->get();
            return $categories;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // store all product added 
    public static function storeDocument($request)
    {
        return array(
            "question" => $request->question,
            "category_id" => $request->category_id,
            "q_description" => $request->q_description,
            "difficulty_level" => $request->difficulty_level,
            'exam_id' => $request->exam_id
        );
    }

    // store question   
    public static function createQuestion($request)
    {
        try {
            $exam = Exam::findOrFail($request['exam_id']);
            if($exam){
                $questionIds = Question::where('exam_id', $exam->exam_id)->pluck('question_id');
                Option::whereIn('question_id', $questionIds)->delete();
                Question::where('exam_id',  $exam->exam_id)->delete();
            }
            
            if (!$exam) {
                return HttpResponseHelper::errorResponse(["Exam not found."], 404);
            }
            if ($request->file('question_file')) {
                $import = new QuestionImports;
                Excel::import($import, $request->file('question_file'));
                $questionCount  = count(array_slice($import->data->toArray(), 1));
                if ($questionCount >= $exam->total_questions) {
                    return HttpResponseHelper::errorResponse(["Maximum question limit reached for this exam."], 400);
                }
                foreach (array_slice($import->data->toArray(), 1) as $item) {
                    $result =    Question::create([
                        'question' => $item[0],
                        'category_id' => $exam->category_id,
                        'exam_id' => $request['exam_id'],
                        'q_description' => $item[1],
                        'difficulty_level' => $item[2],
                    ]);
                    $data = [];
                    $value = [3, 4, 5, 6];
                    foreach ($value as $vl) {
                        $data[] = [
                            'option' => $item[$vl],
                            'is_correct' => $item[7] == $vl ? $vl : 0,
                            'question_id' => $result->question_id,
                        ];
                    }
                    Option::insert($data);
                }
                return true;
            }
            $examResult = Exam::findOrFail($request->exam_id);
            // Use a single query to count the questions instead of fetching all
            $questionCount = Question::where("exam_id", $examResult->exam_id)->count();
            if ($questionCount >= $examResult->total_questions) {
                return HttpResponseHelper::errorResponse(["Maximum question limit reached for this exam."], 400);
            }
            // Use `exists()` to check if the question already exists instead of fetching the entire row
            $questionExist = Question::where("exam_id", $examResult->exam_id)
                ->where("question", $request->question)
                ->exists();

            if ($questionExist) {
                return HttpResponseHelper::errorResponse(["Question already exists for this exam."], 400);
            }
            return Question::create(self::storeDocument($request));
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // show single question here 
    public static function showQuestion($q_id)
    {
        try {
            return Question::with('option')->findOrFail($q_id);
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // update question 
    public static function updateQuestion($request, $q_id)
    {
        try {

            $question = Question::findOrFail($q_id);
            // return $request->all() ;
            $questionData = self::storeDocument($request);
            // return    $questionData; 
            $question->update($questionData);
            foreach (json_decode($request->options ?? '[]') as $item) {
                Option::where('option_id', $item->option_id)->update([
                    'option' => $item->option,
                    'is_correct' => $item->is_correct,
                    'question_id' => $request->question_id,
                ]);
            }
            return $question;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // destroy question 
    public static function destroyQuestion($q_id)
    {
        try {
            $question = Question::findOrFail($q_id);
            return $question->delete();
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
}
