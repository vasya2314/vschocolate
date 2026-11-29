<?php

use App\Actions\Giveaway\DrawGiveawayAction;
use App\Services\Vk\VkSettings;
use App\View\Components\Alert;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

// Розыгрыш по посту ВК: условия «репост» и «подписка» включаются по отдельности. Результат не сохраняется.

const POST_URL = 'https://vk.ru/wall-227476428_2744';

beforeEach(function () {
    $this->actingAsSuperAdmin();
    app(VkSettings::class)->setServiceToken('SERVICE-TOKEN');

    // Сделали репост: 1, 2, 3, 4 и сообщество -555; подписчики: 2, 4, 7, 8. Можно переопределить в тесте.
    $this->reposters = [1, 2, 3, 4, -555];
    $this->members = [2, 4, 7, 8];
    $this->vkError = null;

    Http::fake(function (Request $r) {
        if ($this->vkError) return Http::response(['error' => $this->vkError]);

        return match (true) {
            str_ends_with($r->url(), 'likes.getList') => Http::response(['response' => [
                'count' => count($this->reposters), 'items' => $this->reposters,
            ]]),
            str_ends_with($r->url(), 'groups.getMembers') => Http::response(['response' => [
                'count' => count($this->members), 'items' => $this->members,
            ]]),
            str_ends_with($r->url(), 'groups.isMember') => Http::response(['response' => array_map(
                fn ($id) => ['user_id' => (int) $id, 'member' => in_array((int) $id, $this->members) ? 1 : 0],
                explode(',', $r['user_ids']),
            )]),
            str_ends_with($r->url(), 'users.get') => Http::response(['response' => array_map(
                fn ($id) => ['id' => (int) $id, 'first_name' => "Имя{$id}", 'last_name' => "Фамилия{$id}", 'photo_100' => "https://pp.userapi.com/{$id}.jpg"],
                explode(',', $r['user_ids']),
            )]),
        };
    });

    $this->draw = fn (array $data = []) => $this->post(route('giveaway.draw'), $data + [
        'post_url' => POST_URL, 'winners_count' => 1, 'require_repost' => 1, 'require_member' => 1,
    ]);
});

function winnerIds(): array
{
    return collect(session('giveaway_result')['winners'])->pluck('id')->sort()->values()->all();
}

test('репост + подписка: победитель среди подписчиков, сделавших репост', function () {
    ($this->draw)()->assertRedirect(route('giveaway.index'));

    $result = session('giveaway_result');
    expect($result['reposts_count'])->toBe(4)
        ->and($result['not_member_count'])->toBe(2)
        ->and($result['eligible_count'])->toBe(2)
        ->and($result['winners'])->toHaveCount(1)
        ->and($result['winners'][0]['id'])->toBeIn([2, 4]);

    Http::assertSent(fn (Request $r) => str_ends_with($r->url(), 'likes.getList')
        && $r['owner_id'] == -227476428 && $r['item_id'] == 2744 && $r['filter'] === 'copies'
        && $r['access_token'] === 'SERVICE-TOKEN');
    Http::assertSent(fn (Request $r) => str_ends_with($r->url(), 'groups.isMember') && $r['group_id'] == 227476428);
});

test('только репост: участвуют все, кто сделал репост, кроме сообществ', function () {
    ($this->draw)(['require_member' => 0, 'winners_count' => 10]);

    expect(winnerIds())->toBe([1, 2, 3, 4]);
    Http::assertNotSent(fn (Request $r) => str_contains($r->url(), 'groups.'));
});

test('только подписка: участвуют все подписчики сообщества', function () {
    ($this->draw)(['require_repost' => 0, 'winners_count' => 10]);

    expect(winnerIds())->toBe([2, 4, 7, 8])
        ->and(session('giveaway_result')['reposts_count'])->toBeNull();
    Http::assertSent(fn (Request $r) => str_ends_with($r->url(), 'groups.getMembers') && $r['group_id'] == 227476428);
    Http::assertNotSent(fn (Request $r) => str_ends_with($r->url(), 'likes.getList'));
});

test('без условий розыгрыш не запускается', function () {
    ($this->draw)(['require_repost' => 0, 'require_member' => 0])
        ->assertSessionHas(Alert::TYPE_ERROR, 'Отметьте хотя бы одно условие: репост или подписку');

    Http::assertNothingSent();
});

test('победители не повторяются, даже если просят больше, чем участников', function () {
    ($this->draw)(['winners_count' => 10]);

    expect(winnerIds())->toBe([2, 4]);
});

test('страница показывает победителя со ссылкой на профиль, история не ведётся', function () {
    $this->members = [4];

    $this->followingRedirects()
        ->post(route('giveaway.draw'), ['post_url' => POST_URL, 'winners_count' => 1, 'require_repost' => 1, 'require_member' => 1])
        ->assertOk()
        ->assertSee('Имя4 Фамилия4')
        ->assertSee('https://vk.com/id4');

    // Повторное открытие страницы — результата уже нет
    $this->get(route('giveaway.index'))->assertOk()->assertDontSee('Имя4 Фамилия4');
});

test('если подходящих участников нет — понятная ошибка', function () {
    $this->members = [];

    ($this->draw)()->assertSessionHas(Alert::TYPE_ERROR, 'Никто из сделавших репост не подписан на сообщество');
});

test('ошибка ВК показывается пользователю', function () {
    $this->vkError = ['error_code' => 15, 'error_msg' => 'Access denied'];

    ($this->draw)()->assertSessionHas(Alert::TYPE_ERROR, 'Ошибка ВК в likes.getList (код 15): Access denied');
});

test('без сервисного ключа розыгрыш не запускается', function () {
    app(VkSettings::class)->setServiceToken(null);

    ($this->draw)()->assertSessionHas(Alert::TYPE_ERROR);
    Http::assertNothingSent();
});

test('проверяет ссылку на пост', function () {
    ($this->draw)(['post_url' => 'https://vk.com/club227476428'])->assertSessionHasErrors('post_url');
});

test('распознаёт разные форматы ссылок', function (string $url) {
    expect(DrawGiveawayAction::parsePostUrl($url))->toBe([-227476428, 2744]);
})->with([
    'https://vk.ru/wall-227476428_2744',
    'https://vk.com/wall-227476428_2744',
    'https://vk.com/club227476428?w=wall-227476428_2744',
    'vk.com/wall-227476428_2744?from=feed',
]);

test('раздел доступен только супер-администратору', function () {
    $this->actingAsUser();

    $this->get(route('giveaway.index'))->assertForbidden();
});

test('сервисный ключ сохраняется в настройках зашифрованным и не выводится на страницу', function () {
    $this->post(route('settings.saveVkSettings'), ['vk_service_token' => 'NEW-SERVICE-TOKEN'])
        ->assertRedirect(route('settings.index'))
        ->assertSessionHas(Alert::TYPE_SUCCESS);

    expect(app(VkSettings::class)->serviceToken())->toBe('NEW-SERVICE-TOKEN')
        ->and(\App\Models\Setting::find(VkSettings::SERVICE_TOKEN)->value)->not->toContain('NEW-SERVICE-TOKEN');

    $this->get(route('settings.index'))->assertOk()->assertDontSee('NEW-SERVICE-TOKEN');
});
