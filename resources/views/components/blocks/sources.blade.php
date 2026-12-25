{{-- Источники клиентов за период --}}
<div class="min-w-0 panel p-5 sm:p-6">
    <h4 class="mb-1 text-lg font-bold tracking-tight">Источники клиентов</h4>
    <p class="mb-4 text-xs text-gray-400">Новые клиенты и выручка по площадке клиента за месяц</p>

    @if($rows->isEmpty())
        <p class="text-sm text-gray-400">За этот период данных нет</p>
    @else
        <div class="space-y-3">
            @foreach($rows as $row)
                <div>
                    <div class="flex items-baseline justify-between gap-2 text-sm">
                        <span class="font-medium text-gray-700 truncate">{{ $row['name'] }}</span>
                        <span class="text-gray-700 whitespace-nowrap">{{ kopToRubView($row['revenue']) }} <span class="text-gray-400">· {{ $row['share'] }}%</span></span>
                    </div>
                    <div class="h-2 mt-1 overflow-hidden bg-gray-100 rounded-full">
                        <div class="h-full bg-brand rounded-full" style="width: {{ $row['revenue'] / $maxRevenue * 100 }}%"></div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">
                        Новых клиентов: {{ $row['clients'] }} · заказов: {{ $row['orders'] }}
                        <x-orders.delivery :cost="$row['delivery_cost']" />
                    </p>
                </div>
            @endforeach
        </div>
    @endif
</div>
