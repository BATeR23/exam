<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tasks') // УБЕРИТЕ ->whereNull('deleted_at')
            ],
            'comp_date' => [
                'required',
                'date_format:d.m.Y'
            ],
            'author' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-zA-Zа-яА-ЯёЁ\s]+$/u'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The title field is required',
            'title.unique' => 'The title must be unique',
            'comp_date.required' => 'The comp_date field is required',
            'comp_date.date_format' => 'Date must be in format dd.mm.yyyy',
            'author.required' => 'The author field is required',
            'author.regex' => 'The author must contain only letters',
        ];
    }
}
