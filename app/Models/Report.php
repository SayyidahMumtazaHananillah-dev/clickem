<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    protected $table = 'reports';
    protected $primaryKey = 'id_report';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'id_user',
        'target_type',
        'target_id',
        'reason',
        'status',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function targetGame(): ?Game
    {
        return $this->target_type === 'game' ? Game::find($this->target_id) : null;
    }

    public function targetReview(): ?Review
    {
        return $this->target_type === 'review' ? Review::with(['user', 'game'])->find($this->target_id) : null;
    }
}
