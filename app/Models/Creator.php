<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Creator extends Model
{
    protected $table = 'creators';
    protected $primaryKey = 'id_creator';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'studio_name',
        'bio',
        'social_link',
        'avatar_url',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function games(): HasMany
    {
        return $this->hasMany(Game::class, 'id_creator', 'id_creator');
    }
}
