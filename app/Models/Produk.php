<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;


class Produk extends Model implements HasMedia

{
    use InteractsWithMedia;
    protected $table = 'produk';

    protected $fillable = [
        'nama_barang',
        'kode_barang',
        'price',
        'tgl_masuk',
        'quantity'
    ];
}
