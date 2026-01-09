<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ulasan extends Model
{
    use HasFactory;

    // Pastikan nama tabel sesuai dengan di database (ulasan atau ulasans)
protected $table = 'ulasan'; // Wajib jika nama tabel bukan 'ulasans'

public function user()
{
    // Pastikan foreign key-nya adalah user_id
    return $this->belongsTo(User::class, 'user_id');
}

    protected $fillable = [
        'destinasi_id',
        'user_id',
        'rating',
        'komentar',
    ];

    // Otomatis memuat data user setiap kali ulasan dipanggil
    protected $with = ['user'];

    public function destinasi()
    {
        return $this->belongsTo(Destinasi::class, 'destinasi_id');
    }

}