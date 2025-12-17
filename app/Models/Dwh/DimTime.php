<?php

namespace App\Models\Dwh;

use Illuminate\Database\Eloquent\Model;

class DimTime extends Model
{
    protected $connection = 'mysql_dwh';
    protected $table = 'dim_time';
    protected $primaryKey = 'sk_time';
    public $timestamps = false;
}
