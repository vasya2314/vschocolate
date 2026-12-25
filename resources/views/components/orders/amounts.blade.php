@props(['order' => null])

@php
    $amountValue = function (string $field) use ($order) {
        $cost = $order?->{$field};
        $value = old($field, $cost === null ? '' : kopToRub($cost));

        return is_scalar($value) ? $value : '';
    };
@endphp

<x-ui.form.input label="Сумма заказа" placeholder="Сумма заказа" required="required"
    name="amount_total" isAmount="true"
    :value="$amountValue('amount_total')" />
<x-ui.form.input label="Оплаченная сумма заказа" placeholder="Оплаченная сумма заказа" required="required"
    name="amount_payed" isAmount="true"
    :value="$amountValue('amount_payed')" />
<x-ui.form.input label="Стоимость доставки" placeholder="Без доставки"
    name="delivery_cost" isAmount="true"
    :value="$amountValue('delivery_cost')" />
<p class="self-center text-xs text-gray-500">Доставка учитывается отдельно и не влияет на сумму заказа и долг.</p>
