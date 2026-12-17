@props(['label'])

<h2
    {{ $attributes->merge(["class" => "page-title mb-5"]) }}
>
    {{ $label }}
</h2>
