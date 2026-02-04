<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|required|string|max:255',
            'comp_date' => 'sometimes|required|date',
            'author' => 'sometimes|required|string|max:255',
            // Добавьте другие поля, которые можно обновлять
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Заголовок обязателен',
            'title.max' => 'Заголовок не должен превышать 255 символов',
            'comp_date.required' => 'Дата выполнения обязательна',
            'comp_date.date' => 'Некорректный формат даты',
            'author.required' => 'Автор обязателен',
            'author.max' => 'Имя автора не должно превышать 255 символов',
        ];
    }
}
