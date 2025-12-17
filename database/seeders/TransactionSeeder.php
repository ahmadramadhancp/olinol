<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $cashiers = User::whereIn('role', ['admin', 'kasir'])->get();
        $paymentMethods = ['cash', 'qris', 'transfer'];
        
        // Buat 50 transaksi dummy
        for ($i = 0; $i < 50; $i++) {
            $totalAmount = 0;
            
            $transaction = Transaction::create([
                'invoice_number' => 'INV-' . date('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'user_id' => $cashiers->random()->id,
                'total_amount' => 0, // akan diupdate nanti
                'paid_amount' => 0, // akan diupdate nanti
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'created_at' => now()->subDays(rand(0, 30)),
            ]);
            
            // Buat 1-5 detail transaksi per transaksi
            $itemCount = rand(1, 5);
            for ($j = 0; $j < $itemCount; $j++) {
                $product = $products->random();
                $quantity = rand(1, 5);
                $subtotal = $product->sell_price * $quantity;
                
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->sell_price,
                    'subtotal' => $subtotal,
                ]);
                
                $totalAmount += $subtotal;
            }
            
            // Update total amount
            $transaction->update([
                'total_amount' => $totalAmount,
                'paid_amount' => $totalAmount + rand(0, 50000), // bisa ada kembalian
            ]);
        }
        
        $this->command->info('50 transactions created successfully!');
    }
}
