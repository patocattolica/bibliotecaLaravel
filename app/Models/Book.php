<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Book extends Model
{
    //
    protected $table = 'books';

    protected $fillable = [
        'title',
        'author_id',
        'isbn',
        'published_year',
        'total_copies',
        'available_copies',
    ];



    // Relación 1:N inversa → un libro pertenece a un autor
    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    // Relación 1:1 → un libro tiene un detalle
    public function detail(): HasOne
    {
        return $this->hasOne(BookDetail::class);
    }

    // Relación N:M → un libro puede tener muchos préstamos
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    // Relación N:M → un libro pertenece a muchos géneros
    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    public function isAvailable(): bool
    {
        return $this->available_copies > 0;
    }
}
