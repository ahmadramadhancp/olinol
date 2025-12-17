<?php

namespace App\Models\Dwh;

use Illuminate\Database\Eloquent\Model;

class FactProductPerformance extends Model
{
    protected $connection = 'mysql_dwh';
    protected $table = 'fact_product_performance';
    public $timestamps = false;

    public function product()
    {
        return $this->belongsTo(DimProduct::class, 'sk_product', 'sk_product');
    }

    public function time()
    {
        return $this->belongsTo(DimTime::class, 'sk_time', 'sk_time');
    }
}
