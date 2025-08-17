<?php

declare(strict_types=1);

namespace Lightit\Fifty410\ChartNotes\Domain\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int    $id
 * @property string $form_answer_group_id
 * @property string $state
 * @property string $created_at
 *
 * @method static Builder<static>|ChartNote newModelQuery()
 * @method static Builder<static>|ChartNote newQuery()
 * @method static Builder<static>|ChartNote query()
 * @method static Builder<static>|ChartNote whereCreatedAt($value)
 * @method static Builder<static>|ChartNote whereFormAnswerGroupId($value)
 * @method static Builder<static>|ChartNote whereId($value)
 * @method static Builder<static>|ChartNote whereState($value)
 *
 * @property string|null $last_reminder_at
 *
 * @method static Builder<static>|ChartNote whereLastReminderAt($value)
 *
 * @mixin \Eloquent
 */
final class ChartNote extends Model
{
    public $timestamps = false;

    protected $table = 'chart_notes';

    protected $guarded = [
        'id',
    ];
}
