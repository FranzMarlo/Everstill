<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BibleVerse extends Model
{
    protected $table = 'bibleverses';

    protected $fillable = [
        'devotion_id',
        'book_id',
        'chapter',
        'verse',
        'text'
    ];

    public function devotion()
    {
        return $this->belongsTo(Devotion::class, 'devotion_id', 'id');
    }

    public function book()
    {
        return $this->belongsTo(BibleBook::class, 'book_id', 'id'); // ← id not book_id
    }
}