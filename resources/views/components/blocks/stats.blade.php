@php
    $tones = ['good' => 'text-emerald-800 bg-emerald-50', 'bad' => 'text-red-800 bg-red-50', 'neutral' => 'text-gray-600 bg-gray-100'];
@endphp
<div class="grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3">
    @foreach($items as $item)
        <section class="panel metric">
            <div class="flex items-center gap-2.5">
                <i class="{{ $item['icon'] }} {{ $item['classes'] }} grid size-9 shrink-0 place-items-center rounded-xl text-lg"></i>
                <h2 class="text-xs font-semibold text-gray-600 sm:text-sm">{{ $item['name'] }}</h2>
            </div>
            <p class="mt-3 text-xl leading-tight font-extrabold tracking-tight sm:text-2xl xl:text-[1.7rem]">{{ $item['value'] }}</p>
            <x-orders.delivery :cost="$item['delivery_cost'] ?? null" class="text-xs text-gray-500" />
            @if($item['delta'] && $item['delta']['text'] !== '—')
                <p class="mt-2 flex flex-wrap items-center gap-1 text-xs text-gray-500" title="{{ $item['delta']['title'] }}">
                    <span class="rounded-md px-1.5 py-0.5 font-bold {{ $tones[$item['delta']['tone']] }}">{{ $item['delta']['text'] }}</span>
                    {{ $item['delta']['suffix'] ?? 'к прошлому месяцу' }}
                </p>
            @endif
        </section>
    @endforeach
</div>
