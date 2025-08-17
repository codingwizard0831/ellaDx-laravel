<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\Domain\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Notifications\Notifiable;
use Lightit\Fifty410\Chats\Domain\Models\Conversation;
use Lightit\Shared\Domain\Models\Plan;
use Tymon\JWTAuth\Contracts\JWTSubject;

/**
 * @property int                             $id
 * @property string                          $ehr_id
 * @property string|null                     $junction_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property string                          $email
 * @property string|null                     $password
 * @property string|null                     $ehr_folder_id
 * @property-read int|null $address_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 *
 * @method static Builder<static>|Patient newModelQuery()
 * @method static Builder<static>|Patient newQuery()
 * @method static Builder<static>|Patient onlyTrashed()
 * @method static Builder<static>|Patient query()
 * @method static Builder<static>|Patient whereCreatedAt($value)
 * @method static Builder<static>|Patient whereDeletedAt($value)
 * @method static Builder<static>|Patient whereEhrId($value)
 * @method static Builder<static>|Patient whereEmail($value)
 * @method static Builder<static>|Patient whereId($value)
 * @method static Builder<static>|Patient wherePassword($value)
 * @method static Builder<static>|Patient whereUpdatedAt($value)
 * @method static Builder<static>|Patient withTrashed()
 * @method static Builder<static>|Patient withoutTrashed()
 * @method static Builder<static>|Patient whereEhrFolderId($value)
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Plan> $plans
 * @property-read int|null $plans_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Conversation> $conversations
 * @property-read int|null $conversations_count
 *
 * @method static Builder<static>|Patient whereJunctionId($value)
 *
 * @mixin \Eloquent
 */
final class Patient extends Model implements
    AuthenticatableContract,
    AuthorizableContract,
    CanResetPasswordContract,
    JWTSubject
{
    use SoftDeletes;
    use Notifiable;
    use Authenticatable;
    use Authorizable;
    use CanResetPassword;

    protected $guarded = [
        'id',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    protected $hidden = ['password'];

    public const PHONE_NUMBER_PATTERN = '/^\(\d{3}\) \d{3}-\d{4}$/';

    public const USA_ZIP_CODE_PATTERN = '/^\d{5}(-\d{4})?$/';

    /**
     * @return HasManyThrough<Plan, PatientPlan, $this>
     */
    public function plans(): HasManyThrough
    {
        return $this->hasManyThrough(
            Plan::class,
            PatientPlan::class,
            'patient_id',
            'id',
            'id',
            'plan_id',
        );
    }

    /**
     * @return HasMany<Conversation, $this>
     */
    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }

    public function hasPassword(): bool
    {
        return ! empty($this->password);
    }
}
