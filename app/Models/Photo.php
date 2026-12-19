<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Guest;

class Photo extends Model
{
    protected $fillable = [
        'guest_id',
        'image_path',
        'caption',
    ];

    public function guest(): BelongsTo{
        return $this->belongsTo(Guest::class);
    }
}