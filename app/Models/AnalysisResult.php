<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalysisResult extends Model
{
    protected $table = 'tb_hasil';
    protected $primaryKey = 'id_hasil';
    protected $fillable = ['id_produk', 'kategori_abc', 'eoq', 'rop'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'id_produk', 'id_produk');
    }
}
