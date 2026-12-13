<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $table = 'tb_transaksi';

    protected $primaryKey = 'trans_id';

    public $timestamps = false;

    protected $fillable = [
        'trans_id_pelanggan',
        'trans_id_layanan',
        'trans_tgl_masuk',
        'trans_tgl_selesai',
        'trans_berat',
        'trans_total',
    ];

    protected function casts(): array
    {
        return [
            'trans_tgl_masuk' => 'date',
            'trans_tgl_selesai' => 'date',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'trans_id_pelanggan', 'pel_id');
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'trans_id_layanan', 'lay_id');
    }
}
