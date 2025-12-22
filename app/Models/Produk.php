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
        'quantity',
        'product_description_short',
        'product_description_long'
    ];

    public function kategoris()
    {
        return $this->belongsToMany(Kategori::class, 'produk_kategoris');
    }   
    public function tags()
    {
        return $this->belongsToMany(Tags::class, 'product_tags','produk_id','tags_id');
    } 
}
