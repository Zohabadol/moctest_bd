<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\HttpResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\TestimonnialRequest;
use App\Services\Admin\TestimonialService; 
use Illuminate\Http\Request  ;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = TestimonialService::getAllTestimonial($request);
        return HttpResponseHelper::successResponse("Testimonial list successfully", $data, 200);
    }     
    /**
     * Store a newly created resource in storage.
     */
    public function store(TestimonnialRequest $request)
    {
        
        $data = TestimonialService::createTestimonial($request);
        return HttpResponseHelper::successResponse("Testimon ial create successfully", $data, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $data = TestimonialService::showTestimonial($id);
        return HttpResponseHelper::successResponse("Testimonial details successfully", $data, 200);
    }

    
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,string $id)
    {
        
         $data = TestimonialService::update($request, $id);
        return HttpResponseHelper::successResponse("Testimonial update successfully", $data, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          $testimonialDestroy = TestimonialService::destroyTestimonial($id);
          return HttpResponseHelper::successResponse("Testimonial delete successfully", $testimonialDestroy, 200);
    }
    
}
