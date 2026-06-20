<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['username', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasUuids, Notifiable;

    public function businesses(): HasMany
    {
        return $this->hasMany(Business::class);
    }

    public function isPremium(): bool
    {
        return $this->account_tier === 'premium'
            && ($this->premium_until === null || $this->premium_until->isFuture());
    }

    public function consumeAiQuota(): bool
    {
        if ($this->isPremium()) {
            return true;
        }

        return (bool) static::query()->getConnection()->transaction(function () {
            $user = static::query()->lockForUpdate()->findOrFail($this->id);

            if (! $user->last_ai_reset->isSameMonth(now())) {
                $user->update([
                    'ai_usage_this_month' => 0,
                    'last_ai_reset' => now(),
                ]);
            }

            if ($user->ai_usage_this_month >= 5) {
                return false;
            }

            $user->increment('ai_usage_this_month');
            $this->refresh();

            return true;
        });
    }

    public function refundAiQuota(): void
    {
        if (! $this->isPremium() && $this->ai_usage_this_month > 0) {
            $this->decrement('ai_usage_this_month');
        }
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'premium_until' => 'datetime',
            'last_ai_reset' => 'datetime',
        ];
    }
}
