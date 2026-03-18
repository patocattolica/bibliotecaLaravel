<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookDetail extends Model
{
    //
    protected $table = 'book_details';

    protected $fillable = [
        'book_id',
        'summary',
        'cover_image',
        'language',
        'pages',
    ];


    // un detalle pertenece a un libro
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
