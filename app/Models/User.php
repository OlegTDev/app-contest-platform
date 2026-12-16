<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use LdapRecord\Laravel\Auth\AuthenticatesWithLdap;
use LdapRecord\Laravel\Auth\LdapAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $login
 * @property string|null $department
 * @property string|null $position
 * @property string|null $city_code
 * @property string|null $phone
 * @property string $password
 * @property UserRole $role
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Collection<int, Contest> $contests
 * @property Collection<int, QuizAnswer> $quizAnswers
 */
#[Fillable(['name', 'email', 'login', 'department', 'position', 'city_code', 'phone', 'password', 'guid', 'domain', 'role'])]
#[Hidden(['password'])]
class User extends Authenticatable implements LdapAuthenticatable, PasskeyUser
{
    use AuthenticatesWithLdap;

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * @return HasMany<Contest, $this>
     */
    public function contests(): HasMany
    {
        return $this->hasMany(Contest::class);
    }

    /**
     * @return HasMany<ContestVote, $this>
     */
    public function votes(): HasMany
    {
        return $this->hasMany(ContestVote::class, 'user_id');
    }

    /**
     * @return HasMany<EntryView, $this>
     */
    public function entryViews(): HasMany
    {
        return $this->hasMany(EntryView::class);
    }

    /**
     * @return HasMany<QuizAnswer, $this>
     */
    public function quizAnswers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class, 'user_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    /**
     * Check if the user has the admin role.
     */
    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN;
    }

    /**
     * Check if the user has the moderator role.
     */
    public function isModerator(): bool
    {
        return $this->role === UserRole::MODERATOR;
    }
}
