<?php

namespace App\Actions\Order;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StoreOrderAction
{
    public function __construct(
        protected SyncOrderProductAction $syncOrderProductAction,
    ) {}

    public function handle(array $fields): Order
    {
        return DB::transaction(function () use ($fields) {
            $order = Order::create([
                'date_issue' => Carbon::parse($fields['date_issue'])->toDateTimeString(),
                'client_id' => $fields['client_id'],
                'description' => $fields['description'],
                'amount_total' => $fields['amount_total'],
                'delivery_cost' => $fields['delivery_cost'] ?? null,
                'amount_payed' => $fields['amount_payed'],
                'status' => $fields['status'],
            ]);

            $this->syncOrderProductAction->handle($order, $fields['product_ids']);

            return $order;
        });
    }
}
