<?php

namespace App\Models;

use Database\Factories\CulinaryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['category_id', 'title', 'slug', 'excerpt', 'description', 'image', 'region', 'address', 'latitude', 'longitude', 'opening_hours', 'price_range', 'facilities', 'status'])]
class Culinary extends Model
{
    /** @use HasFactory<CulinaryFactory> */
    use HasFactory;

    protected $table = 'culinary';

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
