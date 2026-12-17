@php
    $title = "Клиенты";
@endphp

<x-layouts.main title="{{ $title }}">
    <div class="my-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="page-title">{{ $title }}</h1>
        <div class="flex flex-wrap gap-2 [&_.btn]:max-sm:grow">
            <x-ui.form.button-a href="{{ route('client.create') }}" label="Создать клиента" icon="plus-lg" />
            <x-ui.form.button-blue @click="toggleFilter" type="button" label="Фильтр" icon="sliders" />
            @if(!empty(request()->except('page')))
                <x-ui.form.button-blue-a href="{{ route('client.index') }}" label="Сбросить фильтр" />
            @endif
        </div>
    </div>
    @if($clients->isNotEmpty())
        <div class="records mt-5">
            <div class="w-full overflow-x-auto">
                <table class="w-full">
                    <thead>
                    <tr
                        class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50"
                    >
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Имя</th>
                        <th class="px-4 py-3">Телефон</th>
                        <th class="px-4 py-3">Платформа</th>
                        <th class="px-4 py-3">Комментарий</th>
                        <th class="px-4 py-3">Создано</th>
                        <th class="px-4 py-3">Действия</th>
                    </tr>
                    </thead>
                    <tbody
                        class="bg-white divide-y"
                    >
                    @foreach($clients as $client)
                        <tr class="{{ $client->deleted_at ? 'bg-gray-100 border-gray-300 text-gray-400' : 'bg-white border-gray-200 text-gray-700' }}">
                            <td data-label="ID" class="px-4 py-3">{{ $client->id }}</td>
                            <td data-label="Имя" class="px-4 py-3">
                                @if($client->deleted_at)
                                    {{ $client->name }}
                                @else
                                    <a class="font-bold hover:text-brand" href="{{ route('client.edit', $client->id) }}">{{ $client->name }}</a>
                                @endif
                            </td>
                            <td data-label="Телефон" class="px-4 py-3 text-sm whitespace-nowrap">
                                <a href="tel:{{ $client->phone }}">{{ $client->phone_view }}</a>
                            </td>
                            <td data-label="Платформа" class="px-4 py-3 text-sm">
                                {{ $client->fromPlatform->name ?? '-' }}
                            </td>
                            <td data-label="Комментарий" class="px-4 py-3 text-sm">
                                <p class="max-w-xs">
                                    {{ $client->short_comment }}
                                </p>
                            </td>
                            <td data-label="Создано" class="px-4 py-3 text-sm">
                                {{ $client->created_at_view }}
                            </td>
                            <td data-label="Действия" class="px-4 py-3">
                                <div class="flex items-center gap-1 text-sm">
                                    @if(is_null($client->deleted_at))
                                        <a
                                            href="{{ route('client.edit', $client->id) }}"
                                            class="text-brand hover:text-cocoa cursor-pointer"
                                        >
                                            <i class="bi bi-pencil row-icon" aria-hidden="true"></i><span class="sr-only">Изменить</span>
                                        </a>
                                        <form action="{{ route('client.delete', $client->id) }}" method="POST" onsubmit="return confirm('Вы действительно хотите удалить клиента?');">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="text-red-600 hover:text-red-800 cursor-pointer">
                                                <i class="bi bi-trash3 row-icon" aria-hidden="true"></i><span class="sr-only">Удалить</span>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('client.restore', $client->id) }}" method="POST">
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
            <x-common.paginate :data="$clients" />
        </div>
    @else
        <span class="panel mt-5 block p-10 text-center text-gray-500">Не найдено ни одной записи</span>
    @endif

    <x-layouts.filter action="{{ route('client.index') }}">
        <x-ui.form.select
            label="Площадка"
            :options="$fromPlatforms"
            name="from_platform_id"
            class="mb-4"
            multiple
            :value="request('from_platform_id')"
        />

        <x-ui.form.input
            label="Телефон"
            placeholder="Телефон"
            type="tel"
            name="phone"
            class="mb-4"
            :value="request('phone')"
        />
    </x-layouts.filter>
</x-layouts.main>
