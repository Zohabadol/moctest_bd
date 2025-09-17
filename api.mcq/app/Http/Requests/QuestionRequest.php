<?php

namespace App\Http\Requests;

use App\Helpers\HttpResponseHelper;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class QuestionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [ 
            // 'question' => 'required|string|max:255' ,
            // 'category_id' => 'required|exists:categories,category_id', 
            // 'exam_id' => 'required|exists:exams,exam_id',  
            // 'difficulty_level' => 'required|in:easy,medium,hard', 
            // 'q_description' => 'nullable|string|max:255',
          ];
    }
    // show error response when anyone submit it wrong data or missin field
    protected function failedValidation(Validator $validator){
        return HttpResponseHelper::errorResponse($validator->errors()->all(),422);
    }
}
