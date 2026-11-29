<?php

namespace App\Http\Requests\VkSettings;

use Illuminate\Foundation\Http\FormRequest;

class VkSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vk_service_token' => 'required|string',
        ];
    }

    public function attributes(): array
    {
        return [
            'vk_service_token' => 'сервисный ключ приложения',
        ];
    }
}
