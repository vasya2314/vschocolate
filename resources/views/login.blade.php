<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    @include('head', ['title' => 'Вход'])
    <body class="grid min-h-dvh md:grid-cols-2">
        <section class="relative hidden overflow-hidden bg-cocoa md:grid md:place-items-center">
            <img src="{{ Vite::asset('resources/images/berries.svg') }}" class="absolute -bottom-12 -left-12 w-3/5 opacity-50" alt="">
            <img src="{{ Vite::asset('resources/images/berries.svg') }}" class="absolute -top-12 -right-12 w-3/5 rotate-180 opacity-50" alt="">
            <img src="{{ Vite::asset('resources/images/login.jpg') }}" alt="" class="relative aspect-[4/5] w-2/3 max-w-md rounded-[50%_50%_2rem_2rem/40%_40%_2rem_2rem] object-cover ring-1 ring-peach/60 ring-offset-8 ring-offset-cocoa">
        </section>
        <main class="grid place-items-center p-6 sm:p-12">
            <form method="POST" action="{{ route('auth.login') }}" class="w-full max-w-sm">
                @csrf
                <div class="brand mb-12"><img src="{{ asset('favicon.svg') }}" width="40" height="40" alt="">{{ config('app.name') }}</div>
                <x-ui.title.h-1 label="Вход в кабинет" />
                <x-ui.form.input label="Электронная почта" placeholder="name@example.com" required type="email" name="email" class="mt-8"/>
                <x-ui.form.input label="Пароль" placeholder="Введите пароль" required type="password" name="password" value="" class="mt-5"/>
                <x-ui.form.button label="Войти" type="submit" class="mt-7 w-full" icon="arrow-right" />
            </form>
        </main>
    </body>
</html>
