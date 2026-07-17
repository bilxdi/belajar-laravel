<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'cover',
        'category_id',
        'author',
        'synopsis'
    ];

    public function category() {
        // 1 buku memiliki 1 category
        // cotegory_id di ketik karena kita haruse mendefinisikan
        // kolom yang berelasi
        return $this->belongsTo(BookCategory::class, 'category_id');
    }
}
