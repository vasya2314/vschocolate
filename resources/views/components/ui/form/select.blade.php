@props(['label', 'name', 'value' => null, 'multiple' => false, 'nullable' => false, 'options' => [], 'required' => false])

@php($selected = array_map('strval', (array) old($name, $value)))
<div {{ $attributes->class(['control-wrap block text-sm w-full']) }}>
    <label for="field-{{ $name }}" class="text-gray-700">
        {{ $label }} @if($required) <sup class="text-red-500">*</sup> @endif
    </label>
    <select id="field-{{ $name }}" name="{{ $name }}{{ $multiple ? '[]' : '' }}"
        class="form-select block w-full border py-2.5 text-sm focus:outline-none {{ $errors->has($name) ? 'border-red-500' : 'border-gray-300' }}"
        @required($required) @if($multiple) multiple @endif>
        @if($nullable)
            <option value="">Не выбрано</option>
        @endif
        @foreach($options as $key => $val)
            <option value="{{ $key }}" @selected(in_array((string) $key, $selected, true))>{{ $val }}</option>
        @endforeach
    </select>
    @error($name)
        <span class="block mt-1.5 text-red-500">{{ $message }}</span>
    @enderror
</div>
