<?php

namespace App\Http\Controllers\User;

use App\Helpers\HttpResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserAnswerRequest;
use App\Services\User\UserAnswerUserService; 
use Illuminate\Support\Facades\Auth;

class UserAnswerUserController extends Controller
{
      /**
     * Display a listing of the resource.
     */
    public function index( )
    {
      Auth::user();
        $data = UserAnswerUserService::getAllUserAnswer();
        return HttpResponseHelper::successResponse("Categories list successfully", $data, 200);
    }
      /**
     * Store a newly created resource in storage.
     */
    public function store(UserAnswerRequest $request)
    {
        //

        $data = UserAnswerUserService::createUserAnswer($request);
        return HttpResponseHelper::successResponse("Exam Question successfully", $data, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $data = UserAnswerUserService::showQuestion($id);
        return HttpResponseHelper::successResponse("User Answer  details successfully", $data, 200);
    }

      // SHOW  singel user attempt exam count and total result highest ranking 
      public function getExamAttempt( ) 
    {

          $userExamDetails = UserAnswerUserService::getExamAttempt( );
          return HttpResponseHelper::successResponse("user exam attempt and total result successfully", $userExamDetails, 200);
    }

 
}
