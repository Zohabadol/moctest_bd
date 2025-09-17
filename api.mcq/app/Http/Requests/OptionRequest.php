<?php

namespace App\Http\Requests;

use App\Helpers\HttpResponseHelper;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class OptionRequest extends FormRequest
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
            'option' => ['required', 'array', 'min:1'], 
            'option.*.name' => ['required', 'string', 'max:255'], 
        'option.*.is_correct' => ['required', 'integer', 'in:0,1'], 
            'q_description' => 'nullable|string|max:255',
          ];
    }
    // show error response when anyone submit it wrong data or missin field
    protected function failedValidation(Validator $validator){
        return HttpResponseHelper::errorResponse($validator->errors()->all(),422);
    }
}
