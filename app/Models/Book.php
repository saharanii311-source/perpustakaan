<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'isbn',
        'judul',
        'pengarang',
        'stok'
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class, 'book_id', 'id');
    }
}
