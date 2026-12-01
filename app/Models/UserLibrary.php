<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserLibrary extends Model
{
    protected $table = 'user_libraries';
    protected $primaryKey = 'id_library';

    const CREATED_AT = 'acquired_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'id_user',
        'id_game',
        'playtime_minutes',
    ];

    protected function casts(): array
    {
        return [
            'acquired_at' => 'datetime',
            'playtime_minutes' => 'integer',
        ];
    }

    public function getFormattedPlaytimeAttribute(): string
    {
        $mins = (int) $this->playtime_minutes;
        if ($mins < 60) {
            return $mins . ' mnt';
        }
        return number_format($mins / 60, 1, ',', '.') . ' jam';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class, 'id_game', 'id_game');
    }
}
