<?php

namespace App\Services\Admin;

use App\Helpers\HttpResponseHelper;
use App\Helpers\ImageHelpers;
use App\Models\Category;
use App\Traits\Admin\Category\CategoryTrait;
use Illuminate\Http\UploadedFile;

class CategoryService
{
    use CategoryTrait;
    public static function getAllCategories($request)
    {
        try {
            // Fetch all categories from the database and return them
            $query = Category::query();
            $query = Category::with(['children'])->select(
                'category_id',
                'category_name',
                'parent_id',
                'status',
                'thumbnail'
            );
            // $categories = Category::all(); 
            return $query->latest()->get();
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    /** image upload */
    public static function ImageUpload(UploadedFile $file)
    {
        $storagePath = 'images/category';
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        $image = ImageHelpers::resizeImage($file);
        $path = ImageHelpers::saveImage($image, $storagePath, $fileName);
        return $path;
    }

    // store all product added 
    public static function storeDocument($request)
    {

        return array(
            "category_name" => $request->category_name,
            "parent_id" => $request->parent_id,
            'thumbnail' => $request->thumbnail  ? self::ImageUpload($request->thumbnail) : '',
            'status' => $request->status
        );
    }
    // categoy post method 
    public static function createCategory($data)
    {
        try {
             
            return Category::create(self::storeDocument($data));
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    /* specific reosurce update */
    public static function update($request, $id)
    {
        try {
            $category = Category::findOrFail($id);
            if($request->parent_id){
                // $parent = Category::find($data->parent_id); 
                 if($request->parent_id==$category->category_id){
                    return HttpResponseHelper::errorResponse(['Parent category cannot be a child of itself'], 400);
                 }
            }
             
            $categoryData = CategoryService::storeDocument($request); 
            if ($request->thumbnail) {
                $categoryData['thumbnail'] = self::ImageUpload($request->thumbnail);
            } else {
                $categoryData['thumbnail'] = $category->thumbnail;
            }
            return $category->update($categoryData);
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // single category show 
    public static function showCategory($id)
    {
        try {
            return Category::with(['examList.exam.option'  ])->find($id);
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // destroy category 
    public static function destroyCategory($id)
    {
        try {
            $instance = new self();
            $instance->CheckCategoryExist($id);
            return Category::findOrFail($id)->delete();
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // bulk delete in category 
    public static function bulkDestroyCategory($request)
    {
        $ids = $request->input('ids'); // Example: [1, 2, 3, 4]
    //  return $ids;
        // Find categories that have children
        $categoriesWithChildren = Category::whereIn('category_id', $ids)
            ->whereHas('childss')
            ->pluck('category_id')
            ->toArray();
    //  return "welcomn brotehr";
        if (!empty($categoriesWithChildren)) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete categories that have child categories.',
                'categories_with_children' => $categoriesWithChildren
            ], 400);
        }

        // Delete categories that have no children
        Category::whereIn('category_id', $ids)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Categories deleted successfully.'
        ]);
    }
}
