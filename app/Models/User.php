<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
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

    public static function getAllUser(int $perPage = 10)
    {
        $page = request()->get('page', 1);
        $cacheKey = "users_page_{$page}_{$perPage}";
        return Cache::remember($cacheKey, 600, function () use ($perPage) {
            return self::paginate($perPage);
        });
    }
    public static function clearUserCache()
    {
        $totalPages = ceil(self::count() / 10);
        for ($page = 1; $page <= $totalPages; $page++) {
            Cache::forget("users_page_{$page}_10");
        }
    }
}
