<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitQuizRequest extends FormRequest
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
            'duration_seconds' => ['required', 'integer', 'min:0', 'max:7200'],
            'answers' => ['required', 'array', 'min:1', 'max:50'],
            'answers.*.vocabulary_id' => ['required', 'integer'],
            'answers.*.selected_vocabulary_id' => ['nullable', 'integer'],
        ];
    }
}
