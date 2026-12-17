@php($user = auth()->user())
<header class="border-b border-gray-200 bg-white">
    <div class="page-wrap flex h-17 items-center justify-between">
        <button class="flex items-center gap-3 font-bold lg:hidden" @click="toggleSideMenu" aria-controls="navigation" :aria-expanded="isSideMenuOpen.toString()">
            <i class="bi bi-list text-2xl"></i>{{ config('app.name') }}
        </button>
        <span class="hidden items-center gap-2 text-sm font-semibold text-gray-600 lg:flex">
            <i class="bi bi-calendar4 text-brand"></i>{{ Str::ucfirst(now()->locale('ru')->isoFormat('dddd, D MMMM YYYY')) }}
        </span>
        <div class="relative" @click.away="closeProfileMenu">
            <button @click="toggleProfileMenu" class="flex items-center gap-3 text-sm font-semibold" aria-label="Меню профиля" :aria-expanded="isProfileMenuOpen.toString()">
                <span class="grid size-9 place-items-center rounded-full bg-peach text-cocoa">{{ mb_strtoupper(mb_substr($user->firstname ?: $user->email, 0, 1)) }}</span>
                <span class="hidden max-w-56 truncate sm:block">{{ $user->firstname ?: $user->email }} {{ $user->lastname }}</span>
                <i class="bi bi-chevron-down text-xs"></i>
            </button>
            <div x-cloak x-show="isProfileMenuOpen" class="panel absolute right-0 z-30 mt-2 w-52 p-2">
                <a class="menu-option" href="{{ route('profile.edit') }}"><i class="bi bi-person"></i> Профиль</a>
                <a class="menu-option" href="{{ route('logout') }}"><i class="bi bi-box-arrow-right"></i> Выйти</a>
            </div>
        </div>
    </div>
</header>
