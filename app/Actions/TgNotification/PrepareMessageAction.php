<?php

namespace App\Actions\TgNotification;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class PrepareMessageAction
{
    public function handle(int $days): string
    {
        $from = Carbon::today();
        $orders = Order::with('products')
            ->whereBetween('date_issue', [$from->toDateString(), $from->copy()->addDays($days)->toDateString()])
            ->orderBy('date_issue')
            ->get();

        if ($orders->isEmpty()) {
            return 'Заказов к выдаче не найдено :(';
        }

        return $orders
            ->groupBy(fn (Order $order) => Carbon::parse($order->date_issue)->format('d.m.Y'))
            ->map(function (Collection $orders, string $date) {
                $messages = $orders->map(fn (Order $order) => $this->formatOrder($order));

                return "<b>{$date}:</b>\n" . $messages->implode("\n\n");
            })
            ->implode("\n—————————————\n");
    }

    private function formatOrder(Order $order): string
    {
        $products = $order->products->implode('name', ', ');

        return implode("\n", array_filter([
            "🛒 | Заказ №{$order->id} ({$products})",
            "Сумма: {$order->amount_total_view}. (оплачено: {$order->amount_payed_view})",
            deliveryLabel($order->delivery_cost),
            "Статус: {$order->status_view}",
        ]));
    }
}
