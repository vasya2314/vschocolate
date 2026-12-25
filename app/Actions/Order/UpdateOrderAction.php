<?php

namespace App\Actions\Order;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class UpdateOrderAction
{
    public function __construct(
        protected SyncOrderProductAction $syncOrderProductAction,
    ) {}

    public function handle(array $fields, Order $order): Order
    {
        return DB::transaction(function () use ($fields, $order) {
            $data = Arr::only($fields, ['status', 'description', 'amount_total', 'amount_payed', 'delivery_cost']);

            if (isset($fields['date_issue'])) {
                $data['date_issue'] = Carbon::parse($fields['date_issue'])->toDateTimeString();
            }

            $order->update($data);

            if (isset($fields['product_ids'])) {
                $this->syncOrderProductAction->handle($order, $fields['product_ids']);
            }

            return $order->refresh();
        });
    }
}
