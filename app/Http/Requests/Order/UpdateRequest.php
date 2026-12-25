<?php

namespace App\Http\Requests\Order;

use App\Http\Requests\Order\Concerns\PreparesAmounts;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    use PreparesAmounts;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => 'sometimes|required|in:' . implode(',', Order::getAllStatuses()),
            'date_issue' => 'sometimes|required|date',
            'description' => 'sometimes|required|string',
            ...$this->amountRules($this->route('order')),
            'product_ids' => [
                'sometimes',
                'required',
                'array',
                function (string $attribute, array $value, \Closure $fail) {
                    $res = Product::whereIn('id', $value)->pluck('id')->toArray();

                    $diff = array_diff($value, $res);

                    if(!empty($diff)) $fail('Значения нет в списке разрешенных');
                },
            ]
        ];
    }

    public function attributes(): array
    {
        return [
            'date_issue' => 'дата выдачи',
            'description' => 'описание',
            ...self::AMOUNT_ATTRIBUTES,
            'status' => 'статус',
            'product_ids' => 'товары',
        ];
    }
}
