<?php

namespace App\Actions\Giveaway;

use App\Exceptions\BusinessException;
use App\Services\Vk\VkApi;
use App\Services\Vk\VkSettings;

/**
 * Розыгрыш по посту сообщества ВК. Условия включаются по отдельности:
 *  - репост: участники — пользователи, сделавшие репост поста;
 *  - подписка: участник должен состоять в сообществе.
 * Только подписка (без репоста) — разыгрывается среди всех подписчиков сообщества.
 * Победители выбираются криптостойким генератором (random_int). Результат не сохраняется.
 *
 * Ограничение ВК: видны только репосты на стены; репост в личные сообщения API не показывает.
 */
class DrawGiveawayAction
{
    private const PAGE = 1000;
    private const MEMBERS_CHUNK = 500;
    /** Не больше 50 000 репостов / подписчиков — защита от бесконечной выборки */
    private const MAX_PAGES = 50;

    public function __construct(
        private readonly VkApi $vk,
        private readonly VkSettings $settings,
    ) {
    }

    /**
     * @return array{post_url: string, require_repost: bool, require_member: bool, reposts_count: ?int,
     *               not_member_count: ?int, eligible_count: int, winners: array<array{id: int, name: string, photo: ?string}>}
     * @throws BusinessException
     */
    public function handle(string $postUrl, bool $requireRepost, bool $requireMember, int $winnersCount): array
    {
        if (!$requireRepost && !$requireMember) {
            throw new BusinessException('Отметьте хотя бы одно условие: репост или подписку');
        }

        $token = $this->settings->serviceToken();
        if (!$token) {
            throw new BusinessException('Не указан сервисный ключ приложения ВК (Настройки → ВК: розыгрыши)');
        }

        [$ownerId, $postId] = self::parsePostUrl($postUrl);
        if ($ownerId > 0) {
            throw new BusinessException('Это пост со страницы пользователя, а нужен пост сообщества');
        }
        $groupId = -$ownerId;

        $reposters = null;
        $notMember = null;

        if ($requireRepost) {
            $reposters = $this->paginate('likes.getList', $token, [
                'type' => 'post',
                'owner_id' => $ownerId,
                'item_id' => $postId,
                'filter' => 'copies',
            ], 'репостов');

            if (!$reposters) {
                throw new BusinessException('У поста нет ни одного репоста от пользователей');
            }

            $eligible = $requireMember ? $this->onlyMembers($token, $groupId, $reposters) : $reposters;
            $notMember = $requireMember ? count($reposters) - count($eligible) : null;

            if (!$eligible) {
                throw new BusinessException('Никто из сделавших репост не подписан на сообщество');
            }
        } else {
            $eligible = $this->paginate('groups.getMembers', $token, ['group_id' => $groupId], 'подписчиков');

            if (!$eligible) {
                throw new BusinessException('В сообществе нет подписчиков');
            }
        }

        return [
            'post_url' => $postUrl,
            'require_repost' => $requireRepost,
            'require_member' => $requireMember,
            'reposts_count' => $reposters === null ? null : count($reposters),
            'not_member_count' => $notMember,
            'eligible_count' => count($eligible),
            'winners' => $this->profiles($token, self::pickRandom($eligible, $winnersCount)),
        ];
    }

    /**
     * «https://vk.com/wall-227476428_2744», «vk.ru/club1?w=wall-227476428_2744» → [-227476428, 2744]
     *
     * @throws BusinessException
     */
    public static function parsePostUrl(string $url): array
    {
        if (!preg_match('/wall(-?\d+)_(\d+)/', $url, $m)) {
            throw new BusinessException('Не удалось распознать ссылку на пост. Пример: https://vk.com/wall-227476428_2744');
        }

        return [(int) $m[1], (int) $m[2]];
    }

    /** Случайные победители без повторов (частичная перетасовка Фишера — Йетса) */
    public static function pickRandom(array $ids, int $count): array
    {
        $ids = array_values($ids);
        $count = min($count, count($ids));

        for ($i = 0; $i < $count; $i++) {
            $j = random_int($i, count($ids) - 1);
            [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];
        }

        return array_slice($ids, 0, $count);
    }

    /**
     * Постраничная выборка ID пользователей ({count, items}); сообщества (отрицательные ID) отбрасываются.
     *
     * @throws BusinessException
     */
    private function paginate(string $method, string $token, array $params, string $what): array
    {
        $ids = [];

        for ($page = 0; ; $page++) {
            if ($page === self::MAX_PAGES) {
                throw new BusinessException('Слишком много ' . $what . ': больше ' . self::MAX_PAGES * self::PAGE);
            }

            $response = $this->vk->call($method, $token, $params + [
                'count' => self::PAGE,
                'offset' => $page * self::PAGE,
            ]);

            $items = $response['items'] ?? [];
            foreach ($items as $id) {
                if ((int) $id > 0) $ids[(int) $id] = true;
            }

            if (count($items) < self::PAGE) break;
        }

        return array_keys($ids);
    }

    /** Те из $userIds, кто состоит в сообществе */
    private function onlyMembers(string $token, int $groupId, array $userIds): array
    {
        $members = [];

        foreach (array_chunk($userIds, self::MEMBERS_CHUNK) as $chunk) {
            $response = $this->vk->call('groups.isMember', $token, [
                'group_id' => $groupId,
                'user_ids' => implode(',', $chunk),
            ]);

            foreach ($response ?? [] as $row) {
                if (($row['member'] ?? 0) == 1) $members[] = (int) $row['user_id'];
            }
        }

        return $members;
    }

    /** [{id, name, photo}] в порядке выигрыша */
    private function profiles(string $token, array $userIds): array
    {
        $users = collect($this->vk->call('users.get', $token, [
            'user_ids' => implode(',', $userIds),
            'fields' => 'photo_100',
        ]) ?? [])->keyBy('id');

        return array_map(fn (int $id) => [
            'id' => $id,
            'name' => trim(($users[$id]['first_name'] ?? '') . ' ' . ($users[$id]['last_name'] ?? '')) ?: "id{$id}",
            'photo' => $users[$id]['photo_100'] ?? null,
        ], $userIds);
    }
}
