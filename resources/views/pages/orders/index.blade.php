@php
    $title = "Заказы";
    $showDelivery = $orders->getCollection()->contains(fn ($order) => $order->delivery_cost !== null);
@endphp

<x-layouts.main title="{{ $title }}">
    <div class="my-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="page-title">{{ $title }}</h1>
        <div class="flex flex-wrap gap-2 [&_.btn]:max-sm:grow">
            <x-ui.form.button-a href="{{ route('order.create') }}" label="Новый заказ" icon="plus-lg" />
            <x-ui.form.button-blue-a href="{{ route('order.calendar') }}" label="Календарь" icon="calendar3" />
            <x-ui.form.button-blue @click="toggleFilter" type="button" label="Фильтр" icon="sliders" />
            @if(!empty(request()->except('page')))
                <x-ui.form.button-blue-a href="{{ route('order.index') }}" label="Сбросить фильтр" />
            @endif
        </div>
    </div>
    @if($orders->isNotEmpty())
        <div class="records orders-table mt-5">
            <div class="w-full overflow-x-auto">
                <table class="w-full">
                    <thead>
                    <tr
                        class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50"
                    >
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Дата выдачи</th>
                        <th class="px-4 py-3">Клиент</th>
                        <th class="px-4 py-3">Товары</th>
                        <th class="px-4 py-3">Сумма</th>
                        @if($showDelivery)
                            <th class="px-4 py-3">Доставка</th>
                        @endif
                        <th class="px-4 py-3">Статус</th>
                        <th class="px-4 py-3">Создано</th>
                        <th class="px-4 py-3">Действия</th>
                    </tr>
                    </thead>
                    <tbody
                        class="bg-white divide-y"
                    >
                    @foreach($orders as $order)
                        <tr class="{{ $order->deleted_at ? 'bg-gray-100 border-gray-300 text-gray-400' : 'bg-white border-gray-200 text-gray-700' }}">

                            <td data-label="ID" class="px-4 py-3">{{ $order->id }}</td>
                            <td data-label="Дата выдачи" class="px-4 py-3 text-sm">{{ $order->date_issue_view }}</td>
                            <td data-label="Клиент" class="px-4 py-3 text-sm min-w-36
                                @if(!is_null($order->client->deleted_at)) {{ 'text-red-600' }} @endif
                            ">
                                <div>
                                    @if(is_null($order->client->deleted_at))
                                        <a href="{{ route('client.edit', $order->client->id) }}" class="font-bold hover:text-brand hover:underline">{{ $order->client->name }}</a>
                                    @else
                                        <p class="font-bold">{{ $order->client->name }}</p>
                                    @endif
                                    <a class="block text-xs text-gray-500 whitespace-nowrap" href="tel:{{ $order->client->phone }}">{{ $order->client->phone_view }}</a>
                                </div>
                            </td>
                            <td data-label="Товары" class="px-4 py-3 text-sm min-w-48">
                                <div>
                                    @forelse($order->products as $product)
                                        <span @class(['text-red-600' => $product->deleted_at])>{{ $product->name }}{{ $loop->last ? '' : ',' }}</span>
                                    @empty
                                        —
                                    @endforelse
                                    <p class="mt-1 text-xs text-gray-500">{{ $order->short_description }}</p>
                                </div>
                            </td>
                            <td data-label="Сумма" class="px-4 py-3 text-sm whitespace-nowrap">
                                <div>
                                    {{ $order->amount_total_view }}
                                    <p class="mt-1 text-xs font-medium text-gray-500">Оплачено {{ $order->amount_payed_view }}</p>
                                </div>
                            </td>
                            @if($showDelivery)
                                <td data-label="Доставка" class="px-4 py-3 text-sm whitespace-nowrap">
                                    {{ $order->delivery_cost_view }}
                                </td>
                            @endif
                            <td data-label="Статус" class="px-4 py-3 text-xs whitespace-nowrap">
                                <x-orders.status :order="$order" />
                            </td>
                            <td data-label="Создано" class="px-4 py-3 text-sm">
                                {{ $order->created_at_view }}
                            </td>
                            <td data-label="Действия" class="px-4 py-3">
                                <div class="flex items-center gap-1 text-sm">
                                    @if(is_null($order->deleted_at))
                                        <a
                                            href="{{ route('order.edit', $order->id) }}"
                                            class="text-brand hover:text-cocoa cursor-pointer"
                                        >
                                            <i class="bi bi-pencil row-icon" aria-hidden="true"></i><span class="sr-only">Изменить</span>
                                        </a>
                                        <form action="{{ route('order.delete', $order->id) }}" method="POST" onsubmit="return confirm('Вы действительно хотите удалить заказ?');">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="text-red-600 hover:text-red-800 cursor-pointer">
                                                <i class="bi bi-trash3 row-icon" aria-hidden="true"></i><span class="sr-only">Удалить</span>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('order.restore', $order->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-gray-500 hover:text-gray-700 cursor-pointer">
                                                <i class="bi bi-arrow-clockwise row-icon" aria-hidden="true"></i><span class="sr-only">Восстановить</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <x-common.paginate :data="$orders" />
        </div>
    @else
        <span class="panel mt-5 block p-10 text-center text-gray-500">Не найдено ни одной записи</span>
    @endif

    <x-layouts.filter action="{{ route('order.index') }}">
        <x-ui.form.select
            label="Статус"
            :options="$statuses"
            name="statuses"
            class="mb-4"
            multiple
            :value="request('statuses')"
        />
        <x-ui.form.select
            label="Товары"
            :options="$products"
            name="products"
            class="mb-4"
            multiple
            :value="request('products')"
        />
        <x-ui.form.input
            label="Дата выдачи с"
            type="date"
            name="date_from"
            class="mb-4"
            value="{{ request('date_from') }}"
        />
        <x-ui.form.input
            label="Дата выдачи по"
            type="date"
            name="date_to"
            class="mb-4"
            value="{{ request('date_to') }}"
        />
    </x-layouts.filter>
</x-layouts.main>
