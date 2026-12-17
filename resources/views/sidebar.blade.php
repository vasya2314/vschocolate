<div x-cloak x-show="isSideMenuOpen" @click="closeSideMenu" class="fixed inset-0 z-40 bg-cocoa/40 lg:hidden"></div>
<aside id="navigation" x-cloak class="fixed inset-y-0 left-0 z-50 w-60 overflow-y-auto bg-cocoa text-white transition-transform lg:translate-x-0"
       :inert="!isSideMenuOpen && mobile ? 'inert' : null" :class="isSideMenuOpen ? 'translate-x-0' : '-translate-x-full'">
    <div class="flex min-h-full flex-col px-4 py-6">
        <div class="flex items-center justify-between px-2">
            <a class="brand" href="{{ route('dashboard.index') }}">
                <img src="{{ asset('favicon.svg') }}" width="36" height="36" alt=""> {{ config('app.name') }}
            </a>
            <button class="lg:hidden p-1" @click="closeSideMenu" aria-label="Закрыть меню"><i class="bi bi-x-lg"></i></button>
        </div>
        <nav class="mt-10 space-y-1.5" aria-label="Навигация">
            @foreach($menu as $item)
                <a href="{{ $item['href'] }}" class="nav-link" @if(request()->routeIs(...$item['routes'])) aria-current="page" @endif>
                    <i class="bi {{ $item['icon'] }}"></i>{{ $item['name'] }}
                </a>
            @endforeach
            @if(auth()->user()->isSuperAdmin())
                <div class="mt-6 border-t border-white/10 pt-6">
                    <a href="{{ route('settings.index') }}" class="nav-link" @if(request()->routeIs('settings.*', 'product.*', 'fromPlatform.*')) aria-current="page" @endif>
                        <i class="bi bi-gear"></i>Настройки
                    </a>
                </div>
            @endif
        </nav>
        <img src="{{ Vite::asset('resources/images/berries.svg') }}" class="mt-auto pt-10 opacity-50" alt="">
    </div>
</aside>
