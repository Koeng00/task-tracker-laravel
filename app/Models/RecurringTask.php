<?php

namespace App\Models;

use App\Enums\TaskFrequency;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $uuid
 * @property int $user_id
 * @property int|null $category_id
 * @property string $title
 * @property string|null $description
 * @property string $frequency
 * @property array<array-key, mixed>|null $frequency_config
 * @property \Illuminate\Support\Carbon|null $start_date
 * @property \Illuminate\Support\Carbon|null $end_date
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read Category|null $category
 * @property-read Collection<int, Task> $tasks
 * @property-read int|null $tasks_count
 * @property-read User $user
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask whereFrequency($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask whereFrequencyConfig($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecurringTask withoutTrashed()
 *
 * @mixin \Eloquent
 */
#[Fillable(['user_id', 'category_id', 'title', 'description', 'frequency', 'frequency_config', 'start_date', 'end_date'])]
class RecurringTask extends Model
{
    use HasUuids, SoftDeletes;

    protected function casts()
    {
        return [
            'frequency' => TaskFrequency::class,
            'frequency_config' => 'array',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function getKeyName()
    {
        return 'uuid';
    }

    public function uniqueIds()
    {
        return ['uuid'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class,'recurring_task_id','id');
    }

}
