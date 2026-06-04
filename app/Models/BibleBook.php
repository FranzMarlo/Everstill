<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BibleBook extends Model
{
    use HasFactory;
    protected $table = 'biblebook';

    protected $fillable = ['name', 'testament'];

    // A book has many verses
    public function verses()
    {
        return $this->hasMany(BibleVerse::class, 'book_id');
    }
}
