<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    protected $table = 'games';
    protected $primaryKey = 'id_game';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'id_creator',
        'id_category',
        'title',
        'slug',
        'description',
        'price',
        'discount_percent',
        'visibility',
        'moderation',
        'view_count',
        'cover_url',
        'itch_url',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'discount_percent' => 'integer',
            'view_count' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function scopeCatalogVisible(Builder $query): Builder
    {
        return $query->where('visibility', 'published')->where('moderation', 'approved');
    }

    public function getFinalPriceAttribute(): float
    {
        $price = (float) $this->price;
        $discount = (int) $this->discount_percent;
        if ($discount <= 0) {
            return $price;
        }
        return round($price * (100 - $discount) / 100, 2);
    }

    public function getIsFreeAttribute(): bool
    {
        return $this->final_price <= 0;
    }

    public function getCoverVariantAttribute(): int
    {
        return (($this->id_game - 1) % 4) + 1;
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Creator::class, 'id_creator', 'id_creator');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'id_category', 'id_category');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'game_tag', 'id_game', 'id_tag');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'id_game', 'id_game');
    }

    public function visibleReviews(): HasMany
    {
        return $this->hasMany(Review::class, 'id_game', 'id_game')->where('is_deleted', false);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'id_game', 'id_game');
    }

    public function libraries(): HasMany
    {
        return $this->hasMany(UserLibrary::class, 'id_game', 'id_game');
    }
}
