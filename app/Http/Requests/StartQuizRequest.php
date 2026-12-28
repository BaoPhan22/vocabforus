<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StartQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'language_id' => ['required', 'integer', 'exists:languages,id'],
            'level_id' => ['required', 'integer', 'exists:levels,id'],
            'topic_id' => ['nullable', 'integer', 'exists:topics,id'],
            'show_phonetic' => ['nullable', 'boolean'],
            'vocabulary_ids' => ['nullable', 'array', 'max:50'],
            'vocabulary_ids.*' => ['integer', 'exists:vocabularies,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'language_id.required' => 'Vui lòng chọn ngôn ngữ.',
            'level_id.required' => 'Vui lòng chọn cấp độ.',
        ];
    }
}
