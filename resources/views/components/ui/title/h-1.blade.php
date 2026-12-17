@props(['label'])

<h1
    {{ $attributes->merge(["class" => "page-title mb-5"]) }}
>
    {{ $label }}
</h1>
