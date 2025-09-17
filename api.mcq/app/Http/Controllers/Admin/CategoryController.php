<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\HttpResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Services\Admin\CategoryService;
use Illuminate\Http\Request  ;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = CategoryService::getAllCategories($request);
        return HttpResponseHelper::successResponse("Categories list successfully", $data, 200);
    }     
    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
        
        $data = CategoryService::createCategory($request);
        return HttpResponseHelper::successResponse("Category create successfully", $data, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $data = CategoryService::showCategory($id);
        return HttpResponseHelper::successResponse("Category details successfully", $data, 200);
    }

    
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,string $id)
    {
        
         $data = CategoryService::update($request, $id);
        return HttpResponseHelper::successResponse("Category update successfully", $data, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          $categoryDestroy = CategoryService::destroyCategory($id);
          return HttpResponseHelper::successResponse("Category delete successfully", $categoryDestroy, 200);
    }
    // bulk category delete 
    public function bulkDestroyCategory(Request $request){
        $data = CategoryService::bulkDestroyCategory($request);
        return HttpResponseHelper::successResponse("Categories deleted successfully", $data, 200);
    }
}
