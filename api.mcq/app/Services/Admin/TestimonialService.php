<?php

namespace App\Services\Admin;

use App\Helpers\HttpResponseHelper;
use App\Helpers\ImageHelpers;
use App\Models\Category;
use App\Models\Testimonial;
use App\Traits\Admin\Category\CategoryTrait;
use Illuminate\Http\UploadedFile;

class TestimonialService
{
    use CategoryTrait;
    public static function getAllTestimonial($request)
    {
        try {
            // Fetch all testimonial from the database and return them
            $query = Testimonial::query();
            return $query->latest()->get();
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    /** image upload */
    public static function ImageUpload(UploadedFile $file)
    {
        $storagePath = 'images/testimonial';
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        $image = ImageHelpers::resizeImage($file);
        $path = ImageHelpers::saveImage($image, $storagePath, $fileName);
        return $path;
    }

    // store all testimonial added
    public static function storeDocument($request)
    {
        return array(
            "name" => $request->name,
            "pic" => $request->pic ? self::ImageUpload($request->pic) : '',
            "designation" => $request->designation,
            "comment" => $request->comment,
            "rating" => $request->rating,
            "status" => $request->status
        );
    }
    //testimonial post method 
    public static function createTestimonial($data)
    {
        try {
            return Testimonial::create(self::storeDocument($data));
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    /* specific reosurce update */
    public static function update($request, $id)
    {
        try {
            $testimonial = Testimonial::findOrFail($id);
            $testimonialData = TestimonialService::storeDocument($request);
            if ($request->pic) {
                $testimonialData['thumbnail'] = self::ImageUpload($request->pic);
            } else {
                $testimonialData['thumbnail'] = $testimonial->pic;
            }
            return $testimonial->update($testimonialData);
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // single category show 
    public static function showTestimonial($id)
    {
        try {
            return Testimonial::findOrFail($id);
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // destroy testimonial
    public static function destroyTestimonial($id)
    {
        try {
            return Testimonial::findOrFail($id)->delete();
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
}
