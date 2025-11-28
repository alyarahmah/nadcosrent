<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Foreign key ke pelanggan
            $table->foreignId('costume_id')->constrained('costumes')->onDelete('cascade'); // Foreign key ke kostum
            $table->string('transaction_code')->unique(); // Kode unik transaksi
            $table->date('rental_date'); // Tanggal mulai sewa
            $table->date('return_date'); // Tanggal harus kembali
            $table->date('actual_return_date')->nullable(); // Tanggal pengembalian aktual
            $table->decimal('total_price', 10, 2); // Total harga
            $table->decimal('shipping_cost', 10, 2)->default(0); // Ongkos kirim
            $table->string('payment_proof')->nullable(); // Bukti pembayaran
            $table->string('status', 20)->default('pending'); // Status: pending, paid, shipped, returned, completed, cancelled
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};