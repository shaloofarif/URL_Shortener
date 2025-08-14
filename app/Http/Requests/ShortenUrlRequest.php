<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShortenUrlRequest extends FormRequest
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
            'original_url' => ['required','url','max:2048'],
            'custom_code'  => ['nullable','alpha_dash','min:4','max:30','unique:urls,code'],
            'expires_in'   => ['nullable','in:never,1h,24h,7d,30d'],
        ];
    }

    public function messages(): array
    {
        return [
            'custom_code.unique' => 'This alias is already taken. Try another.',
        ];
    }
}
