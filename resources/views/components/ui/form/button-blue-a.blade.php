@props(['label', 'href', 'icon' => null])

<a {{ $attributes->class(['btn btn-secondary']) }} href="{{ $href }}">
    @if($icon)<i class="bi bi-{{ $icon }}" aria-hidden="true"></i>@endif
    {{ $label }}
</a>
