<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\OptionController;
use App\Http\Controllers\Admin\ExamListController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\UserAnswerController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\User\CategoryUserController;
use App\Http\Controllers\User\ExamUserController;
use App\Http\Controllers\User\OptionUserController;
use App\Http\Controllers\User\UserAnswerUserController;
use App\Http\Controllers\User\UserSubscriptionController;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
// auth api 
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// forgot api 
Route::post('forgot/password/mail-send', [AuthController::class, 'forgot']);
Route::post('forgot-code-check', [AuthController::class, 'forgot_code_check']);
Route::post('forgot-password-update', [AuthController::class, 'forgot_password_update']);
Route::post('password/reset', [AuthController::class, 'password_reset']);


Route::get('profile', [AuthController::class, 'profile']);
Route::put('profile', [AuthController::class, 'update_profile']);

Route::get('/auth/google', function () {
    return Socialite::driver('google')->stateless()->redirect();
});
Route::get('/google/callback',  [AuthController::class, 'googleLogin']);
Route::get("dashboard", [DashboardController::class, 'index']);
Route::resource("question", QuestionController::class)->only([
    'index',
    'show',
    'store',
    'update',
    'destroy',
]);
// subscribe 
Route::post("subscribe", [UserSubscriptionController::class, 'store']);
Route::group(['middleware' =>  ['adminPermission'], 'prefix' => 'admin'], function () {

    Route::get("dashboard", [DashboardController::class, 'index']);
    Route::get('profile', [AuthController::class, 'profile']);
    //   category route 
    Route::resource("category", CategoryController::class)->only([
        'index',
        'show',
        'store',
        'update',
        'destroy',
    ]);
    // forgot api 
    Route::get('user-list', [AuthController::class, 'userList']);
    Route::get('user-list/{id}', [AuthController::class, 'showUserList']);
    Route::post('bulk-destroy-category', [CategoryController::class, 'bulkDestroyCategory']);
    //   category route 
    Route::resource("question", QuestionController::class)->only([
        'index',
        'show',
        'store',
        'update',
        'destroy',
    ]);
    //   category route 
    Route::resource("option", OptionController::class)->only([
        'index',
        'show',
        'store',
        'update',
        'destroy',
    ]);
    //   exam list 
    Route::resource("exam", ExamController::class)->only([
        'index',
        'show',
        'store',
        'update',
        'destroy',

    ]);

    //   user answer shit 
    Route::resource("user-answer", UserAnswerController::class)->only([
        'index',
        'show',
        'store',
        'update',
        'destroy',

    ]);
    //   exam list route 
    Route::resource("exam-list", ExamListController::class)->only([
        'index',
        'show',
        'store',
        'update',
        'destroy',
    ]);
    //  testimonial api call here 
    Route::resource("testimonial", TestimonialController::class)->only([
        'index',
        'show',
        'store',
        'update',
        'destroy',
    ]);
    // subscribe email delete show 
    Route::resource("subscribe", SubscriptionController::class)->only([
        'index',
        'destroy',
    ]);
    // contact api route 
    Route::resource("contact", ContactController::class)->only([
        'index',
        'show',
        'store',
        'destroy',
    ]);
});

Route::get('user-list/{id}', [AuthController::class, 'showUserList']);
// Route::group(['middleware' =>  'userPermission', 'prefix' => 'user'], function () {
//   category route 
Route::resource("category", CategoryUserController::class)->only([
    'index',
    'show',
]);
//   category route 
Route::resource("question", QuestionController::class)->only([
    'index',
    'show',
]);
//   category route 
Route::resource("option", OptionUserController::class)->only([
    'index',
    'show',
]);
//   exam list 
Route::resource("exam", ExamUserController::class)->only([
    'index',
    'show',
]);
//   user answer shit 
Route::resource("user-answer", UserAnswerUserController::class)->only([
    'store',
    'index',
    'show',

]);
// });
//   category route 
Route::resource("exam-list", ExamListController::class)->only([
    'index',
    'show',
    'store',
    'update',
    'destroy',
]);
Route::get('exam-ranking/{exam_id}', [ExamListController::class, 'getExamRanking']);
Route::get('exam-result/{exam_id}', [ExamListController::class, 'getExamResult']);
Route::get('user/dashboard-details', [UserAnswerUserController::class, 'getExamAttempt']);
//  testimonial api call here 
Route::resource("user/testimonial", TestimonialController::class)->only([
    'index',
    'show',
    'store',
    'update',
    'destroy',
]);
// contact route 
Route::resource("contact", ContactController::class)->only([
    'store',
    'index'
]);
