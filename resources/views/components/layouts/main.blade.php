<!DOCTYPE html>
<html x-data="data()" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    @include('head', compact('title'))
    <body @resize.window="mobile = window.innerWidth < 1024; if (!mobile) closeSideMenu()"
          @keydown.escape.window="closeSideMenu(); closeProfileMenu(); closeFilter()"
          :class="{ 'overflow-hidden': isSideMenuOpen || isFilterOpen }">
        @include('sidebar')
        <div class="lg:pl-60">
            @include('header')
            <main class="page-wrap pb-12">
                <x-alert />
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
