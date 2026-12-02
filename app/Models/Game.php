<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Game extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'is_playable',
        'thumbnail',
        'video_url',
        'video_path',
        'play_url',
        'description',
        'usage_guide',
    ];

    protected $casts = [
        'is_playable' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}