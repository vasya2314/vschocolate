<?php

namespace App\View\Composers\Common;

use Illuminate\View\View;

class SidebarComposers
{
    public function compose(View $view): void
    {
        $view->with('menu', [
            ['name' => 'Главная', 'icon' => 'bi-grid', 'href' => route('dashboard.index'), 'routes' => ['dashboard.index']],
            ['name' => 'Заказы', 'icon' => 'bi-bag', 'href' => route('order.index'), 'routes' => ['order.index', 'order.create', 'order.edit']],
            ['name' => 'Календарь', 'icon' => 'bi-calendar3', 'href' => route('order.calendar'), 'routes' => ['order.calendar']],
            ['name' => 'Клиенты', 'icon' => 'bi-people', 'href' => route('client.index'), 'routes' => ['client.*']],
        ]);
    }
}
