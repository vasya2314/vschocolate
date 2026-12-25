@php
    $pageTitle = "Календарь заказов";
    $weekdays = ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];
    $dotClasses = [
        \App\Models\Order::STATUS_ACCEPT => 'bg-orange-400',
        \App\Models\Order::STATUS_PROGRESS => 'bg-gray-400',
        \App\Models\Order::STATUS_COMPLETE => 'bg-green-500',
        \App\Models\Order::STATUS_CANCELED => 'bg-red-400',
    ];
    $tabClass = fn (bool $active) => $active
        ? 'bg-brand text-white'
        : 'bg-white text-gray-600 hover:bg-gray-100';
@endphp

<x-layouts.main title="{{ $pageTitle }}">
    <x-ui.title.h-2 label="{{ $pageTitle }}" class="mt-6" />

    {{-- Навигация --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
        <div class="flex items-center gap-2">
            <a href="{{ route('order.calendar', ['view' => $mode, 'date' => $prev]) }}"
               class="flex items-center justify-center size-10 panel text-gray-600 hover:bg-gray-100"
               aria-label="Назад">
                <i class="bi bi-chevron-left"></i>
            </a>
            <a href="{{ route('order.calendar', ['view' => $mode, 'date' => $next]) }}"
               class="flex items-center justify-center size-10 panel text-gray-600 hover:bg-gray-100"
               aria-label="Вперёд">
                <i class="bi bi-chevron-right"></i>
            </a>
            <h3 class="ml-2 text-lg font-semibold text-gray-700">{{ $title }}</h3>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('order.calendar', ['view' => $mode]) }}"
               class="px-3 py-2 text-sm font-medium panel text-gray-600 hover:bg-gray-100">
                Сегодня
            </a>
            <div class="flex overflow-hidden panel text-sm font-medium">
                <a href="{{ route('order.calendar', ['view' => 'month', 'date' => $date]) }}"
                   class="px-3 py-2 {{ $tabClass($mode === 'month') }}">Месяц</a>
                <a href="{{ route('order.calendar', ['view' => 'week', 'date' => $date]) }}"
                   class="px-3 py-2 {{ $tabClass($mode === 'week') }}">Неделя</a>
            </div>
            <a href="{{ route('order.create') }}"
               aria-label="Новый заказ" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i><span class="hidden sm:inline ml-1">Заказ</span>
            </a>
        </div>
    </div>

    {{-- Легенда статусов --}}
    <div class="flex flex-wrap gap-3 mb-5 text-xs text-gray-600">
        @foreach($statuses as $value => $label)
            <span class="inline-flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full {{ $dotClasses[$value] }}"></span>{{ $label }}
            </span>
        @endforeach
    </div>

    {{-- Сетка (от 1024px) --}}
    <div class="hidden lg:block min-w-0 mb-8 overflow-hidden panel">
        <div class="grid grid-cols-7 border-gray-200 text-xs font-semibold tracking-wide text-center text-gray-500 uppercase border-b bg-gray-50">
            @foreach($weekdays as $i => $weekday)
                <div class="py-2 {{ $i >= 5 ? 'text-brand' : '' }}">{{ $weekday }}</div>
            @endforeach
        </div>
        <div class="grid grid-cols-7">
            @foreach($days as $day)
                <div class="min-w-0 border-b border-r border-gray-200 p-1.5 {{ $mode === 'week' ? 'min-h-[24rem]' : 'min-h-[9rem]' }} {{ $day['in_period'] ? '' : 'bg-gray-50' }}">
                    <div class="flex items-center justify-between mb-1">
                        <a href="{{ route('order.index', ['date_from' => $day['date'], 'date_to' => $day['date']]) }}"
                           title="Заказы за {{ $day['label'] }}"
                           class="flex items-center justify-center w-6 h-6 text-xs rounded-full hover:bg-peach
                               {{ $day['is_today'] ? 'bg-orange-400 text-white font-bold hover:bg-orange-500' : ($day['in_period'] ? 'text-gray-700' : 'text-gray-400') }}">
                            {{ $day['day'] }}
                        </a>
                        @if($day['orders']->isNotEmpty())
                            <span class="text-[10px] text-gray-400 whitespace-nowrap">{{ $day['sum'] }}</span>
                        @endif
                    </div>
                    <x-orders.delivery :cost="$day['delivery_cost']" class="text-right text-[10px] text-gray-500" />
                    <div class="space-y-1">
                        @foreach($day['orders'] as $order)
                            @php($productsText = $order->products->pluck('name')->implode(', ') ?: 'без товаров')
                            <a href="{{ route('order.edit', $order->id) }}"
                               title="Заказ №{{ $order->id }}: {{ $productsText }} · {{ $order->client->name }} · {{ $order->amount_total_view }}{{ deliveryLabel($order->delivery_cost, ' · ') }} · {{ $order->status_view }}"
                               class="block px-1.5 py-1 text-xs rounded-md bg-gray-50 hover:bg-peach {{ $order->status === \App\Models\Order::STATUS_CANCELED ? 'line-through text-gray-400' : 'text-gray-700' }}">
                                <span class="flex items-center gap-1">
                                    <span class="w-2 h-2 shrink-0 rounded-full {{ $dotClasses[$order->status] ?? 'bg-gray-300' }}"></span>
                                    <span class="shrink-0 text-gray-400">{{ \Carbon\Carbon::parse($order->date_issue)->format('H:i') }}</span>
                                    <span class="shrink-0 font-semibold">№{{ $order->id }}</span>
                                    <span class="truncate">{{ $productsText }}</span>
                                </span>
                                <x-orders.delivery :cost="$order->delivery_cost" class="pl-3 text-[11px] text-gray-500" />
                            </a>
                            @if($mode === 'week')
                                <div class="pl-4 pb-1 text-[11px] text-gray-500">
                                    {{ $order->client->name }} · <span class="whitespace-nowrap">{{ $order->amount_total_view }}</span>
                                    @if($order->debt > 0 && $order->status !== \App\Models\Order::STATUS_CANCELED)
                                        · <span class="text-red-500 whitespace-nowrap">долг {{ kopToRubView($order->debt) }}</span>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Список по дням (телефон и планшет) --}}
    @php($phoneDays = array_filter($days, fn ($d) => $d['in_period'] && ($d['orders']->isNotEmpty() || $d['is_today'])))
    <div class="lg:hidden min-w-0 mb-8 space-y-4">
        @forelse($phoneDays as $day)
            <div class="overflow-hidden panel">
                <a href="{{ route('order.index', ['date_from' => $day['date'], 'date_to' => $day['date']]) }}"
                   class="flex items-center justify-between px-4 py-2 text-sm font-semibold border-b border-gray-200
                       {{ $day['is_today'] ? 'bg-orange-50 text-orange-600' : 'bg-gray-50 text-gray-700' }}">
                    <span class="min-w-0 truncate">{{ $day['label'] }} @if($day['is_today']) · сегодня @endif</span>
                    @if($day['orders']->isNotEmpty())
                        <span class="ml-3 shrink-0 text-xs font-normal text-gray-500 whitespace-nowrap">
                            {{ $day['orders']->count() }} · {{ $day['sum'] }}
                            <x-orders.delivery :cost="$day['delivery_cost']" />
                        </span>
                    @endif
                </a>
                @forelse($day['orders'] as $order)
                    <a href="{{ route('order.edit', $order->id) }}" class="flex items-center gap-3 px-4 py-2.5 text-sm border-b last:border-b-0 border-gray-100">
                        <span class="w-2.5 h-2.5 shrink-0 rounded-full {{ $dotClasses[$order->status] ?? 'bg-gray-300' }}"></span>
                        <span class="shrink-0 text-gray-400">{{ \Carbon\Carbon::parse($order->date_issue)->format('H:i') }}</span>
                        <span class="flex-1 min-w-0 {{ $order->status === \App\Models\Order::STATUS_CANCELED ? 'line-through text-gray-400' : 'text-gray-700' }}">
                            <span class="block truncate"><b>№{{ $order->id }}</b> {{ $order->products->pluck('name')->implode(', ') ?: 'без товаров' }}</span>
                            <span class="block truncate text-xs text-gray-400">{{ $order->client->name }}</span>
                        </span>
                        {{-- Сумма и долг не переносятся и не сжимаются --}}
                        <span class="shrink-0 text-right whitespace-nowrap">
                            <span class="block text-gray-500">{{ $order->amount_total_view }}</span>
                            <x-orders.delivery :cost="$order->delivery_cost" class="text-xs text-gray-500" />
                            @if($order->debt > 0 && $order->status !== \App\Models\Order::STATUS_CANCELED)
                                <span class="block text-xs text-red-500">долг {{ kopToRubView($order->debt) }}</span>
                            @endif
                        </span>
                    </a>
                @empty
                    <p class="px-4 py-2.5 text-sm text-gray-400">Заказов нет</p>
                @endforelse
            </div>
        @empty
            <span class="block font-light text-red-500">Заказов за этот период нет</span>
        @endforelse
    </div>
</x-layouts.main>
