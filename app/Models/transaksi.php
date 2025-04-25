<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jenis_transaksi',
        'jumlah',
        'deskripsi',
        'tanggal_transaksi',
    ];

    protected $jenisTransaksi = ['masuk','Keluar'];

    public function users(){
        return $this->belongsTo(User::class);
    }
}
