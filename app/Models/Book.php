<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
    'category_id',
    'isbn',
    'title',
    'author',
    'publisher',
    'publish_year',
    'shelf_location',
    'cover_path',
    'is_recommended',
    'stock_total',
    'stock_available',
];

    protected function casts(): array
    {
        return [
            'is_recommended' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function loanDetails(): HasMany
    {
        return $this->hasMany(LoanDetail::class);
    }
}