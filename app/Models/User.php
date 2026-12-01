<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'username',
        'display_name',
        'email',
        'password_hash',
        'role',
        'status',
        'avatar_url',
        'banner_url',
        'bio',
        'social_links',
        'presence_status',
        'playing_game_id',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'social_links' => 'array',
        ];
    }

    public function getDisplayNameOrUsernameAttribute(): string
    {
        return $this->display_name ?: $this->username;
    }

    public function playingGame()
    {
        return $this->belongsTo(Game::class, 'playing_game_id', 'id_game');
    }

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCreator(): bool
    {
        return $this->role === 'creator';
    }

    public function isPlayer(): bool
    {
        return $this->role === 'player';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function creator(): HasOne
    {
        return $this->hasOne(Creator::class, 'id_user', 'id_user');
    }

    public function libraries(): HasMany
    {
        return $this->hasMany(UserLibrary::class, 'id_user', 'id_user');
    }

    public function libraryGames(): BelongsToMany
    {
        return $this->belongsToMany(Game::class, 'user_libraries', 'id_user', 'id_game')
            ->withPivot('acquired_at');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'id_user', 'id_user');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'id_user', 'id_user');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'id_user', 'id_user');
    }

    public function ownsGame(int $gameId): bool
    {
        return $this->libraries()->where('id_game', $gameId)->exists();
    }
}
