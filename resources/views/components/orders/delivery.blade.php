@props(['cost'])

@if($cost !== null)
    <span {{ $attributes->class('block font-normal') }}>{{ deliveryLabel($cost) }}</span>
@endif
