<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePlantRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $r = $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
            'name'    => [$r, 'string', 'max:100'],
            'species' => [$r, 'string', 'max:100'],
            'stock'   => [$r, 'integer', 'min:0', 'max:100000'],
        ];
    }
}
