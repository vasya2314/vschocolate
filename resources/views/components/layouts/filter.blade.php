@props(['action'])
<div x-cloak x-show="isFilterOpen" @click="closeFilter" class="fixed inset-0 z-50 bg-cocoa/40"></div>
<aside x-cloak x-show="isFilterOpen" class="fixed inset-y-0 right-0 z-50 w-full max-w-sm overflow-y-auto bg-white p-6 shadow-xl" aria-label="Фильтр">
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-xl font-bold">Фильтр</h2>
        <button class="size-10 rounded-xl bg-gray-100" @click="closeFilter" aria-label="Закрыть фильтр"><i class="bi bi-x-lg"></i></button>
    </div>
    <form action="{{ $action }}">
        {{ $slot }}
        <div class="mt-6 grid grid-cols-2 gap-3">
            <x-ui.form.button label="Применить" type="submit"/>
            <x-ui.form.button-blue-a label="Сбросить" href="{{ $action }}"/>
        </div>
    </form>
</aside>
