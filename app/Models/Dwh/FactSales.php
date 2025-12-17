<?php

namespace App\Models\Dwh;

use Illuminate\Database\Eloquent\Model;

class FactSales extends Model
{
    // Menggunakan koneksi DWH yang baru saja kita buat
    protected $connection = 'mysql_dwh'; 
    
    // Nama tabel di database DWH
    protected $table = 'fact_sales';

    // Primary Key di tabel fakta biasanya tidak ada atau composite, 
    // tapi Eloquent butuh PK. Kita bisa set false jika tidak mau pakai fitur save/update Eloquent.
    // Atau biarkan default 'id' jika Anda menambahkan kolom id di fact table.
    public $incrementing = false;
    public $timestamps = false; // Fact table biasanya tidak butuh created_at/updated_at dari Laravel

    // Relasi ke Dimensi Waktu
    public function time()
    {
        return $this->belongsTo(DimTime::class, 'sk_time', 'sk_time');
    }

    // Relasi ke Dimensi Kasir
    public function cashier()
    {
        return $this->belongsTo(DimCashier::class, 'sk_cashier', 'sk_cashier');
    }

    // Relasi ke Dimensi Produk (Jika Anda ingin relasi langsung, meski biasanya lewat detail)
    // public function product() ...
}
