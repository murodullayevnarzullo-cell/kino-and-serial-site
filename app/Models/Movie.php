<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'year',
        'type',
        'video_link',
        'language_id',
    ];

    // Movie → Language (bitta kino bitta tilga ega)
    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    // Movie → Category (ko‘pga-ko‘p)
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}
