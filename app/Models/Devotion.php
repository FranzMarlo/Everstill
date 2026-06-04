<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Devotion extends Model
{
    use SoftDeletes;
    protected $table = 'devotions';

    protected $fillable = [
        'author_id',
        'title',
        'content',
        'date_published'
    ];

    public function verses()
    {
        return $this->hasMany(BibleVerse::class, 'devotion_id', 'id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}