<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'groups',
        'username',
        'oidc_sub',
        'firstname',
        'lastname',
        'avatar',
        'oidc_token',
        'oidc_refresh_token',
        'oidc_id_token',
        'credits',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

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
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    /**
     * The OIDC groups of this user.
     *
     * @return list<string>
     */
    public function groupList(): array
    {
        $groups = json_decode($this->groups ?? '[]', true);

        return is_array($groups) ? array_values(array_filter($groups, is_string(...))) : [];
    }

    /**
     * Whether the user is member of at least one of the given groups.
     *
     * @param  array<string>  $groups
     */
    public function inAnyGroup(array $groups): bool
    {
        return array_intersect($groups, $this->groupList()) !== [];
    }
}
