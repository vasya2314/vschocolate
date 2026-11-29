<?php

namespace App\Services\Vk;

use App\Exceptions\BusinessException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/**
 * Вызов методов API ВК.
 * ВК ограничивает частоту запросов (порядка 3 в секунду для ключа приложения),
 * поэтому между вызовами выдерживается пауза vk.request_delay_ms.
 */
class VkApi
{
    private ?float $lastCallAt = null;

    /**
     * @throws BusinessException ошибка ВК или сети — сообщение можно показать пользователю
     */
    public function call(string $method, string $token, array $params = []): mixed
    {
        $this->throttle();

        try {
            $response = Http::asForm()->timeout(15)->post(config('vk.api_url') . $method, $params + [
                'access_token' => $token,
                'v' => config('vk.api_version'),
            ]);
        } catch (ConnectionException $e) {
            throw new BusinessException("ВК не отвечает ({$method}): {$e->getMessage()}");
        }

        if ($error = $response->json('error')) {
            $code = $error['error_code'] ?? '?';
            $message = $error['error_msg'] ?? 'неизвестная ошибка';

            throw new BusinessException("Ошибка ВК в {$method} (код {$code}): {$message}");
        }

        return $response->json('response');
    }

    private function throttle(): void
    {
        $delayMs = (int) config('vk.request_delay_ms');

        if ($delayMs > 0 && $this->lastCallAt !== null) {
            $waitUs = (int) (($this->lastCallAt + $delayMs / 1000 - microtime(true)) * 1_000_000);

            if ($waitUs > 0) usleep($waitUs);
        }

        $this->lastCallAt = microtime(true);
    }
}
