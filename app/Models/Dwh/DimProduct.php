<?php

namespace App\Models\Dwh;

use Illuminate\Database\Eloquent\Model;

class DimProduct extends Model
{
    protected $connection = 'mysql_dwh';
    protected $table = 'dim_product';
    protected $primaryKey = 'sk_product';
    public $timestamps = false;
}
