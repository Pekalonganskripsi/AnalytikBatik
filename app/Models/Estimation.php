<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estimation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'jenis_kain',
        'ukuran_kain',
        'kerumitan',
        'jumlah_warna',
        'jenis_pewarna',
        'lama_pengerjaan',
        'reputasi_pengrajin',
        'kondisi_pasar',
        'harga_rule',
        'kategori_fuzzy',
        'harga_final',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'harga_rule' => 'decimal:2',
        'harga_final' => 'decimal:2',
    ];

    /**
     * Get the user that owns the estimation.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}