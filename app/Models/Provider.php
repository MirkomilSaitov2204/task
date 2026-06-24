<?php

namespace App\Models;

use Database\Factories\ProviderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provider extends Model
{
    /** @use HasFactory<ProviderFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'address',
    ];

    public function rootCategories(): HasMany
    {
        return $this->hasMany(Category::class)->whereNull('parent_id');
    }

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class);
    }
}
