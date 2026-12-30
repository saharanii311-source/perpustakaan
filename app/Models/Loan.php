<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id', 'id');
    }

    public function getJatuhTempoAttribute()
    {
        return $this->tanggal_pinjam->copy()->addDays(7);
    }

    public function getHariTerlambatAttribute(): int
    {
        $akhir = ($this->tanggal_kembali ?? now())->copy()->startOfDay();
        return max(0, (int) $this->jatuh_tempo->startOfDay()->diffInDays($akhir, false));
    }

    public function getDendaAttribute(): int
    {
        return $this->hari_terlambat * 1000;
    }
}
