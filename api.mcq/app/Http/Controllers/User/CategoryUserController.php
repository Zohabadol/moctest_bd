<?php

namespace App\Http\Controllers\User;

use App\Helpers\HttpResponseHelper;
use App\Http\Controllers\Controller;
use App\Services\User\CategoryUserService;
use Illuminate\Http\Request  ;

class CategoryUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = CategoryUserService::getAllCategories($request);
        return HttpResponseHelper::successResponse("Categories list successfully", $data, 200);
    } 
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $data = CategoryUserService::showCategory($id);
        return HttpResponseHelper::successResponse("Category details successfully", $data, 200);
    }
  
}
