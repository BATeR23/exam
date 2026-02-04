<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DeleteTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => [
                'required',
                'integer',
                'exists:tasks,id'
                ]
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'ID is required',
            'id.integer' => 'ID must be an integer',
            'id.exists' => 'Task not found'
        ];
    }
}
