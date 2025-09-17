<?php

namespace App\Services\User;

use App\Helpers\HttpResponseHelper;
use App\Models\Question; 

class QuestionUserService
{
    public static function getAllQuestion()
    {
        try {
            
            // Fetch all categories from the database and return them
            $query = Question::query();
            $categories = $query->with(['option'])->get();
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
             "q_description"=>$request->q_description,
             "difficulty_level" => $request->difficulty_level,
             'exam_id' => $request->exam_id
          );
     }
    // store question   
    public static function createQuestion($request){
        try {
            return Question::create(self::storeDocument($request));
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // show single question here 
    public static function showQuestion($q_id){
        try {
            return Question::findOrFail($q_id);
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        } 
    }
      // update question 
      public static function updateQuestion($request, $q_id){
        try {
            $question = Question::findOrFail($q_id);
            // return $request->all() ;
             $questionData = self::storeDocument($request);
            //  return $questionData;
             $question->update($questionData);
            return $question;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        } 
    }
    // destroy question 
    public static function destroyQuestion($q_id){
        try {
            $question = Question::findOrFail($q_id);
           return $question->delete(); 
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
}
