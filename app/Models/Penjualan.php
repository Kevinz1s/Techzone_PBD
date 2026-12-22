<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'idpenjualan';

    protected $fillable = [
        'subtotal_nilai',
        'ppn',
        'total_nilai',
        'iduser',
        'idmargin_penjualan',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'iduser', 'iduser');
    }

    public function margin()
    {
        return $this->belongsTo(
            MarginPenjualan::class,
            'idmargin_penjualan',
            'idmargin_penjualan'
        );
    }

    public function detail()
    {
        return $this->hasMany(
            DetailPenjualan::class,
            'penjualan_idpenjualan',
            'idpenjualan'
        );
    }
}
