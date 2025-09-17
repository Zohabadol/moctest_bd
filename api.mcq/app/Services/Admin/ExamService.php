<?php

namespace App\Services\Admin;

use App\Helpers\HttpResponseHelper;
use App\Helpers\ImageHelpers;
use App\Mail\ExamNotificationMail;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Subscribe; 
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;

class ExamService
{
    public static function getAllExam($request)
    {
        try {
            $categoryId = request()->input('category_id');
            // Fetch all categories from the database and return them
            $query = Exam::query();
            if (!empty($categoryId)) {
                $query->where('category_id', $categoryId);
            }
            $categories =  $query->with(['exam.option'])->get();
            return $categories;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    /** image upload */
    public static function ImageUpload(UploadedFile $file)
    {
        $storagePath = 'images/exam';
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        $image = ImageHelpers::resizeImage($file);
        $path = ImageHelpers::saveImage($image, $storagePath, $fileName);
        return $path;
    }
    // store all product added 
    public static function storeDocument($request)
    {

        return array(
            "exam_name" => $request->exam_name,
            "category_id" => $request->category_id,
            "total_marks" => $request->total_marks,
            "duration" => $request->duration,
            "total_questions" => $request->total_questions,
            'thumbnail' => $request->thumbnail  ? self::ImageUpload($request->thumbnail) : '',
            'status' => $request->status
        );
    }
    // store option
    public static function createExam($request)
    {
        try {


            $messages = "We’re thrilled to invite you to join our community at  mocktestbd.com, where learning meets opportunity!
            Whether you're here to test your knowledge, explore new subjects, or challenge yourself with engaging quizzes, we have something exciting for everyone. Get started with our easy-to-navigate platform, and start exploring all that we have to offer.
            👉 What you’ll enjoy: 
            Fun and challenging quizzes in various subjects
            Instant feedback and detailed results
            Rankings to compare your progress with others
            A supportive and growing learning community
            Don’t miss out! Click below to get started today: Join Now
            We look forward to welcoming you to mocktestbd.com and helping you on your learning journey.<br/>
            Warm regards,
            The mocktestbd Team";
            $subscribers = Subscribe::pluck('email');

            foreach ($subscribers as $email) {
                Mail::to($email)->send(new ExamNotificationMail($messages));
            }
            return Exam::create(self::storeDocument($request));
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // single option show 
    public static function showExam($id)
    {
        try {
            return Exam::with(['question.option'])->find($id);
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // update option 
    public static function updateExam($request, $id)
    {
        try {
            $exam = Exam::findOrFail($id);
            $examData = ExamService::storeDocument($request);
            if ($request->thumbnail) {
                $examData['thumbnail'] = self::ImageUpload($request->thumbnail);
            } else {
                $examData['thumbnail'] = $exam->thumbnail;
            }
            return $exam->update($examData);
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
    // destroy question 
    public static function destroyExam($id)
    {
        try {

            Question::where('exam_id', $id)->delete();
            $data =  Exam::findOrFail($id);
            return  $data->delete();
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
}
