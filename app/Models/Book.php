<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Book extends Model
{
    protected $fillable = ['author_id', 'title', 'published_year'];

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    // A book can have many genres.
    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }
}
