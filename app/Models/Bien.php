<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bien extends Model
{
    protected $fillable = ['status', 'description', 'price', 'image', 'area', 'rooms', 'localisation', 'category_id', 'images'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /* POUR LES IMAGES SUPPLEMENTAIRES */

    protected $casts = [
        'images' => 'array',
    ];
}
