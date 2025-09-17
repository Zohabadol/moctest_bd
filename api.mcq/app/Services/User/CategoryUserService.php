<?php

namespace App\Services\User;

use App\Helpers\HttpResponseHelper;
use App\Models\Category;
use App\Models\ExamList;
use App\Traits\Admin\Category\CategoryTrait;
use Illuminate\Support\Facades\Auth;

class CategoryUserService
{
    use CategoryTrait;
    public static function getAllCategories($request)
    {
        try {

            $categories = Category::with('child')
                ->whereNull('parent_id')
                ->get(['category_id', 'category_name', 'parent_id', 'status', 'thumbnail']);
            // $categories = Category::all(); 
            return $categories;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }

    // single category show 
    public static function showCategory($id)
    {
        try {
            $userInfo = Auth::user();
            if (!$userInfo) {
                return Category::with(['examList.exam.option'])->find($id);
            }
            $participatedExamIds = ExamList::where('user_id', $userInfo->id)
                ->pluck('exam_id')
                ->toArray();
            $category = Category::with([
                'examList' => function ($query) use ($participatedExamIds) {
                    $query->whereNotIn('exam_id', $participatedExamIds);
                },
                'examList.exam.option' // Load related exam options
            ])->find($id);

            if (!$category) {
                return HttpResponseHelper::errorResponse(["Category not found."], 404);
            }

            return $category;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
}
