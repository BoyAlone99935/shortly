<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Link;


class LinkClicks extends Model
{
    protected $guarded = [];

    //Relationships
    public function link(): BelongsTo
    {
        return $this->belongsTo(Link::class);
    }

    protected function casts(): array
    {
        return [
            'clicked_at' => 'datetime',
        ];
    }
}
