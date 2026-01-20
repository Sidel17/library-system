<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['title', 'isbn', 'qty_available', 'qty_borrowed'];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}