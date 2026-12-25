<?php

use App\Models\Order;

beforeEach(function () {
    $this->actingAsUser();
    $this->travelTo('2026-11-18 12:00:00');
});

test('главная открывается за текущий месяц со всеми блоками', function () {
    Order::factory()->status(Order::STATUS_COMPLETE)->create([
        'date_issue' => '2026-11-18 10:00:00',
        'delivery_cost' => 35_000,
    ]);

    $this->get(route('dashboard.index'))
        ->assertOk()
        ->assertViewHas('month', '2026-11')
        ->assertSee('Доставка ' . rub('350 ₽'))
        ->assertSeeInOrder([
            'Новых клиентов', 'Средний чек', 'Доля отмен',
            'Заказы по дням', 'Выручка по месяцам, 2026',
            'Источники клиентов', 'Популярные товары',
            'Повторные клиенты', 'Нагрузка по дням недели',
            'Долг клиентов',
        ]);
});

test('выбранный и пустой месяц, неверный параметр', function () {
    $this->get(route('dashboard.index', ['month' => '2020-01']))
        ->assertOk()
        ->assertViewHas('month', '2020-01');

    $this->get(route('dashboard.index', ['month' => '2026-13']))
        ->assertOk()
        ->assertViewHas('month', '2026-11');
});
