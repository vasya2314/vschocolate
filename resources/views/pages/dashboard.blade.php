<x-layouts.main title="Главная">
    <div class="my-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="page-title">Обзор</h1>
        <div class="flex flex-wrap items-center gap-3">
            <form action="{{ route('dashboard.index') }}" method="GET" class="month-picker">
                <a aria-label="Предыдущий месяц" href="{{ route('dashboard.index', ['month' => $from->copy()->subMonthNoOverflow()->format('Y-m')]) }}"><i class="bi bi-chevron-left"></i></a>
                <label class="relative flex items-center gap-2">
                    <i class="bi bi-calendar3 text-brand"></i>
                    {{ Str::ucfirst($from->copy()->locale('ru')->isoFormat('MMMM YYYY')) }}
                    <input aria-label="Месяц" type="month" name="month" value="{{ $month }}" class="absolute inset-0 size-full cursor-pointer opacity-0" onclick="this.showPicker?.()" onchange="if(this.value) this.form.submit()">
                </label>
                <a aria-label="Следующий месяц" href="{{ route('dashboard.index', ['month' => $from->copy()->addMonthNoOverflow()->format('Y-m')]) }}"><i class="bi bi-chevron-right"></i></a>
            </form>
            @if($month !== now()->format('Y-m'))
                <a class="text-sm font-bold text-brand" href="{{ route('dashboard.index') }}">Текущий месяц</a>
            @endif
            <x-ui.form.button-a href="{{ route('order.create') }}" label="Новый заказ" icon="plus-lg"/>
        </div>
    </div>
    <div class="grid gap-4 sm:gap-5">
        <x-blocks.stats :from="$from" :to="$to" />
        <x-blocks.orders-chart :from="$from" :to="$to" />
        <x-blocks.year-revenue :from="$from" :to="$to" />
        <div class="grid gap-5 md:grid-cols-2">
            <x-blocks.sources :from="$from" :to="$to" />
            <x-blocks.top-products :from="$from" :to="$to" />
            <x-blocks.repeat-clients :from="$from" :to="$to" />
            <x-blocks.weekday-load :from="$from" :to="$to" />
        </div>
        <x-blocks.debts />
    </div>
</x-layouts.main>
