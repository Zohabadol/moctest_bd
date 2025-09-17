<?php

namespace App\Services\Admin;

use App\Helpers\HttpResponseHelper;
use App\Models\Option;
use Illuminate\Support\Facades\DB;

class OptionService
{
    public static function getAllOption()
    {
        try {
            // Fetch all categories from the database and return them
            $query = Option::query();
            $categories = $query->with('question')->get();
            return $categories;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // store all product added 
    // public static function storeDocument($request)
    // {

    //     return array(
    //         "option" => $request->option,
    //         "question_id" => $request->question_id,
    //     );
    // }
    // store option
    public static function createOption($request)
    {
        try {
            // option come array but create one to one   
            $data = [];
            foreach ($request->option as $item) {
                $data[] = [
                    'option' => $item['name'],
                    'is_correct' => $item['is_correct'],
                    'question_id' => $request->question_id,
                ];
            }
            return Option::insert($data);
            // return Option::create(self::storeDocument($request));
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // single option show 
    public static function showQuestion($id)
    {
        try {
            return Option::findOrFail($id);
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // update option 
    public static function updateOption($request)
    {
        try {
            DB::transaction(function () use ($request) {
                foreach ($request->option as $item) {
                    Option::where('option_id', $item['option_id'])
                        ->where('question_id', $request->question_id) // Ensure it's linked to the correct question
                        ->update(['option' => $item['name']]);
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
            $data =  Option::findOrFail($id);
            return  $data->delete();
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
}
