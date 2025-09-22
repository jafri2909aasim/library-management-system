<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'description',
        'category_id',
        'total_copies',
        'available_copies',
        'publisher',
        'publication_year',
        'cover_image'
    ];

    protected $casts = [
        'publication_year' => 'integer',
        'total_copies' => 'integer',
        'available_copies' => 'integer'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }




            public function isAvailable()
            {
                return $this->available_copies > 0;
            }

    public function getBorrowCountAttribute()
    {
        return $this->borrowings()->where('status', '!=', 'returned')->count();
    }
}
