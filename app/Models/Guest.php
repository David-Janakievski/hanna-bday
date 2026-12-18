<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guest extends Model
{
    protected $fillable = [
        'name',
        'token',
    ];

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }
}