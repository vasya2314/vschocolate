@php
    $title = "Редактирование платформы";
@endphp

<x-layouts.main title="{{ $title }}">
    <div>
        <x-ui.title.h-2 label="{{ $title }}" class="mt-6" />
        <div
            class="panel mb-8 max-w-4xl p-5 sm:p-7"
        >
            <form action="{{ route('fromPlatform.update', $fromPlatform->id) }}" method="POST" class="entry-form">
                @csrf
                @method('patch')
                <x-ui.form.input label="ID" placeholder="ID" type="text" name="id" class="mb-4" value="{{ $fromPlatform->id }}" disabled />
                <x-ui.form.input label="Имя" placeholder="Имя" required="required" type="text" name="name" class="mb-4" value="{{ $fromPlatform->name }}" />
                <x-ui.form.button label="Обновить" type="submit" class="mt-4" />
            </form>
        </div>
    </div>
</x-layouts.main>
