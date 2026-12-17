@props(['label', 'type', 'icon' => null])

<button {{ $attributes->class(['btn btn-secondary']) }} type="{{ $type }}">
    @if($icon)<i class="bi bi-{{ $icon }}" aria-hidden="true"></i>@endif
    {{ $label }}
</button>
