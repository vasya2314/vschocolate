<?php

namespace App\Models;

use App\Traits\Filterable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory, SoftDeletes, Filterable;

    const STATUS_ACCEPT = 'ACCEPT';
    const STATUS_COMPLETE = 'COMPLETE';
    const STATUS_PROGRESS = 'PROGRESS';
    const STATUS_CANCELED = 'CANCELED';

    private const STATUSES = [
        self::STATUS_ACCEPT => 'Принят',
        self::STATUS_COMPLETE => 'Выдан',
        self::STATUS_PROGRESS => 'Выполнен',
        self::STATUS_CANCELED => 'Отменен',
    ];

    /** Цвета бейджа статуса (Tailwind) */
    private const STATUS_CLASSES = [
        self::STATUS_ACCEPT => 'text-orange-700 bg-orange-100',
        self::STATUS_PROGRESS => 'text-gray-700 bg-gray-100',
        self::STATUS_COMPLETE => 'text-green-700 bg-green-100',
        self::STATUS_CANCELED => 'text-red-700 bg-red-100',
    ];

    protected $table = 'orders';

    protected $fillable = [
        'date_issue',
        'client_id',
        'description',
        'amount_total',
        'delivery_cost',
        'amount_payed',
        'status'
    ];

    /** Суммы хранятся в целых копейках */
    protected $casts = [
        'amount_total' => 'integer',
        'delivery_cost' => 'integer',
        'amount_payed' => 'integer',
    ];

    protected $attributes = [
        'status' => self::STATUS_ACCEPT,
    ];

    public static function getAllStatuses(): array
    {
        return array_keys(self::STATUSES);
    }

    public static function statuses(): array
    {
        return self::STATUSES;
    }

    /**
     * Как SUM в SQL, сохраняет разницу между отсутствием доставки и бесплатной доставкой.
     *
     * @param iterable<Order|array{delivery_cost: ?int}> $rows Заказы или итоги по группам.
     */
    public static function deliverySum(iterable $rows): ?int
    {
        $sum = null;

        foreach ($rows as $row) {
            $cost = $row['delivery_cost'];
            if ($cost !== null) {
                $sum = ($sum ?? 0) + $cost;
            }
        }

        return $sum;
    }

    public function getDateIssueViewAttribute(): null|string
    {
        return Carbon::createFromFormat('Y-m-d H:i:s', $this->date_issue)->format('d.m.Y H:i');
    }

    public function getDeliveryCostViewAttribute(): ?string
    {
        return $this->delivery_cost === null ? null : kopToRubView($this->delivery_cost);
    }

    public function getAmountTotalViewAttribute(): null|string
    {
        return kopToRubView($this->amount_total);
    }

    public function getAmountPayedViewAttribute(): null|string
    {
        return kopToRubView($this->amount_payed);
    }

    public function getCreatedAtViewAttribute(): null|string
    {
        return $this->created_at->format('d.m.Y H:i:s');
    }

    public function getStatusViewAttribute(): null|string
    {
        return self::STATUSES[$this->status];
    }

    public function getStatusClassesAttribute(): string
    {
        return self::STATUS_CLASSES[$this->status] ?? '';
    }

    /** Недоплата по заказу в копейках */
    public function getDebtAttribute(): int
    {
        return max(0, $this->amount_total - $this->amount_payed);
    }

    public function getShortDescriptionAttribute(): null|string
    {
        return $this->description ? Str::limit($this->description, 150, '...') : null;
    }

    /** Все заказы, кроме отменённых */
    #[Scope]
    protected function notCanceled(Builder $query): void
    {
        $query->where('status', '!=', self::STATUS_CANCELED);
    }

    /** Заказы с датой выдачи в периоде */
    #[Scope]
    protected function issuedBetween(Builder $query, Carbon $from, Carbon $to): void
    {
        $query->whereBetween('date_issue', [$from, $to]);
    }

    /** Оплаченные не полностью */
    #[Scope]
    protected function underpaid(Builder $query): void
    {
        $query->whereColumn('amount_payed', '<', 'amount_total');
    }

    /**
     * Порядок списка заказов (стандартный SQL — работает и в MySQL, и в SQLite):
     * 1) удалённые — в конце;
     * 2) сначала «Выполнен», затем «Принят», затем остальные;
     * 3) «Выполнен» и «Принят» — по возрастанию даты выдачи (ближайшие сверху), остальные — по убыванию.
     */
    #[Scope]
    protected function orderedForList(Builder $query): void
    {
        $active = [self::STATUS_PROGRESS, self::STATUS_ACCEPT];

        $query
            ->orderByRaw('CASE WHEN deleted_at IS NULL THEN 0 ELSE 1 END')
            ->orderByRaw('CASE status WHEN ? THEN 0 WHEN ? THEN 1 ELSE 2 END', $active)
            ->orderByRaw('CASE WHEN status IN (?, ?) THEN date_issue END ASC', $active)
            ->orderByRaw('CASE WHEN status NOT IN (?, ?) THEN date_issue END DESC', $active);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

}
