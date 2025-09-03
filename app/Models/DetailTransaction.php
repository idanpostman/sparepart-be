<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaction extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan oleh model.
     */
    protected $table = 'detail_transactions';

    /**
     * Atribut yang bisa diisi secara massal.
     */
    protected $fillable = [
        'id_transaksi',
        'id_sparepart',
        'jumlah',
    ];

    /**
     * Menandakan bahwa model ini tidak menggunakan timestamps (created_at, updated_at).
     */
    public $timestamps = false;

    /**
     * Relasi many-to-one ke tabel transactions.
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'id_transaksi');
    }

    /**
     * Relasi many-to-one ke tabel spareparts.
     */
    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class, 'id_sparepart');
    }
}