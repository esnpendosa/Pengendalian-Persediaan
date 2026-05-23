<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'tb_produk';
    protected $primaryKey = 'id_produk';
    protected $fillable = ['nama_produk', 'harga_jual', 'stok'];

    public function sales()
    {
        return $this->hasMany(Sale::class, 'id_produk', 'id_produk');
    }

    public function analysisResult()
    {
        return $this->hasOne(AnalysisResult::class, 'id_produk', 'id_produk');
    }
}
