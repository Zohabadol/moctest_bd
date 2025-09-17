<?php

namespace App\Http\Requests;

use App\Helpers\HttpResponseHelper;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class TestimonnialRequest extends FormRequest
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
        $category_id = $this->route('category');
        return [ 
            'name' => 'required|string|max:255',
            'comment' => 'required|string|max:255',
            'rating' => 'required|integer|between:1,5',  
            'pic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',  
        ];
    }
    // show error response when anyone submit it wrong data or missin field
    protected function failedValidation(Validator $validator){
        return HttpResponseHelper::errorResponse($validator->errors()->all(),422);
    }
}
