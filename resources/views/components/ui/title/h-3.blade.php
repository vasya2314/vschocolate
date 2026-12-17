@props(['label'])

<h3
    {{ $attributes->merge(["class" => "text-lg font-bold tracking-tight mb-5"]) }}
>
    {{ $label }}
</h3>
