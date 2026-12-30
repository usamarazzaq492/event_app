<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'mstuser';  // your table name

    protected $primaryKey = 'userId';  // your PK column

    protected $casts = [
        'interests' => 'array',
    ];

    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'apple_id',
        'email',
        'name',
        'phoneNumber',
        'password',
        'profileImageUrl',
        'shortBio',
        'interests',
        'isActive',
        'emailVerified',
        'verificationCode',
        'terms_accepted_at',
        'terms_version_accepted',
    ];

     /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'verificationCode',
        'remember_token',
    ];

    public const ROLE_USER = 'user';
    public const ROLE_ORGANIZER = 'organizer';
    public const ROLE_MODERATOR = 'moderator';
    public const ROLE_SUPPORT = 'support';
    public const ROLE_FINANCE = 'finance';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_SUPER_ADMIN = 'super_admin';

    public function hasRole(string|array $roles): bool
    {
        $allowed = is_array($roles) ? $roles : [$roles];
        $current = $this->role ?? self::ROLE_USER;

        return in_array($current, $allowed, true);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole([self::ROLE_ADMIN, self::ROLE_SUPER_ADMIN]);
    }

    public function getInterestsAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }
}
