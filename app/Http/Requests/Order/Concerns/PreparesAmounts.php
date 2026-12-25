<?php

namespace App\Http\Requests\Order\Concerns;

use App\Models\Order;
use App\Rules\EqualsAmount;

trait PreparesAmounts
{
    private const AMOUNT_ATTRIBUTES = [
        'amount_total' => 'общая сумма',
        'amount_payed' => 'оплаченная сумма',
        'delivery_cost' => 'стоимость доставки',
    ];

    protected function amountRules(?Order $order = null): array
    {
        $required = $order ? ['sometimes', 'required'] : ['required'];
        $amount = ['bail', 'integer:strict', 'min:0'];

        return [
            'amount_total' => [...$required, ...$amount],
            'amount_payed' => [...$required, ...$amount, new EqualsAmount($order?->amount_total)],
            'delivery_cost' => ['nullable', ...$amount],
        ];
    }

    /** Переводим копию данных в копейки, чтобы после ошибки в форме остались рубли. */
    public function validationData(): array
    {
        $data = parent::validationData();

        foreach (array_keys(self::AMOUNT_ATTRIBUTES) as $field) {
            if (isset($data[$field])) {
                $data[$field] = $this->parseAmount($data[$field]);
            }
        }

        return $data;
    }

    /** Неверный ввод отклонит integer:strict. Предел защищает от переполнения при переводе в копейки. */
    private function parseAmount(mixed $value): int|false
    {
        if (!is_string($value) && !is_int($value)) {
            return false;
        }

        $rubles = filter_var(str_replace([' ', NBSP], '', (string) $value), FILTER_VALIDATE_INT);
        if ($rubles === false || abs($rubles) > intdiv(PHP_INT_MAX, 100)) {
            return false;
        }

        return rubToKop($rubles);
    }
}
