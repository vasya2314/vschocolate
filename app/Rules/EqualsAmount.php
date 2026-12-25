<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

class EqualsAmount implements ValidationRule, DataAwareRule
{
    public function __construct(
        protected mixed $amount
    ) {}

    /** При частичном обновлении без суммы заказа используем сохранённую сумму. */
    public function setData(array $data): static
    {
        $this->amount = $data['amount_total'] ?? $this->amount;

        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Нечисловые значения отклоняет правило integer; здесь сравниваем только целые копейки
        if (!is_int($value) || !is_int($this->amount)) {
            return;
        }

        if ($value > $this->amount) {
            $fail('Значение не может быть больше, чем ' . kopToRub($this->amount));
        }
    }
}
