<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id_category';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'slug',
    ];

    public function games(): HasMany
    {
        return $this->hasMany(Game::class, 'id_category', 'id_category');
    }
}
