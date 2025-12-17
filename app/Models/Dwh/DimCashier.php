<?php

namespace App\Models\Dwh;

use Illuminate\Database\Eloquent\Model;

class DimCashier extends Model
{
    protected $connection = 'mysql_dwh';
    protected $table = 'dim_cashier';
    protected $primaryKey = 'sk_cashier';
    public $timestamps = false;
}
