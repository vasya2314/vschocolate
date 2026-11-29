<?php

namespace App\Services\Vk;

use App\Models\Setting;

/**
 * Настройки ВК. Сервисный ключ приложения нужен розыгрышам: чтение репостов и подписчиков сообщества.
 * Хранится зашифрованным.
 */
class VkSettings
{
    public const SERVICE_TOKEN = 'vk_service_token';

    public function serviceToken(): ?string
    {
        return Setting::getValue(self::SERVICE_TOKEN, encrypted: true);
    }

    public function setServiceToken(?string $token): void
    {
        Setting::setValue(self::SERVICE_TOKEN, $token, encrypted: true);
    }
}
