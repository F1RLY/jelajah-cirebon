<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['destination_id', 'image_path', 'caption', 'sort_order'])]
class DestinationImage extends Model
{
    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}
