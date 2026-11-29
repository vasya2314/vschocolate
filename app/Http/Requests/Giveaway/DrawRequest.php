<?php

namespace App\Http\Requests\Giveaway;

use Illuminate\Foundation\Http\FormRequest;

class DrawRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'post_url' => ['required', 'string', 'max:255', 'regex:/wall-?\d+_\d+/'],
            'require_repost' => 'boolean',
            'require_member' => 'boolean',
            'winners_count' => 'required|integer|min:1|max:20',
        ];
    }

    public function attributes(): array
    {
        return [
            'post_url' => 'ссылка на пост',
            'winners_count' => 'количество победителей',
        ];
    }

    public function messages(): array
    {
        return [
            'post_url.regex' => 'Нужна ссылка на пост вида https://vk.com/wall-227476428_2744',
        ];
    }
}
