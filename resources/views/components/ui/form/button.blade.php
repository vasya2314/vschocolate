@props(['label', 'type', 'icon' => null])

<button {{ $attributes->class(['btn btn-primary']) }} type="{{ $type }}">
    @if($icon)<i class="bi bi-{{ $icon }}" aria-hidden="true"></i>@endif
    {{ $label }}
</button>
