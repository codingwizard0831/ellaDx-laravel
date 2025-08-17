<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Chats\Domain\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @method static Builder<static>|Conversation newModelQuery()
 * @method static Builder<static>|Conversation newQuery()
 * @method static Builder<static>|Conversation query()
 *
 * @property int         $id
 * @property string      $ehr_id
 * @property int         $patient_id
 * @property int         $unread_messages_counter
 * @property string|null $last_opened_at
 * @property string|null $last_reminder_at
 * @property Carbon      $created_at
 * @property Carbon      $updated_at
 *
 * @method static Builder<static>|Conversation whereCreatedAt($value)
 * @method static Builder<static>|Conversation whereEhrId($value)
 * @method static Builder<static>|Conversation whereId($value)
 * @method static Builder<static>|Conversation whereLastOpenedAt($value)
 * @method static Builder<static>|Conversation whereLastReminderAt($value)
 * @method static Builder<static>|Conversation wherePatientId($value)
 * @method static Builder<static>|Conversation whereUnreadMessagesCounter($value)
 * @method static Builder<static>|Conversation whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 */
final class Conversation extends Model
{
    protected $guarded = [
        'id',
    ];
}
