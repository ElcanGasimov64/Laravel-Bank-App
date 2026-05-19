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
            $table->id();
            $table->unsignedBigInteger('sender_wallet_id')->nullable(); // Pulu göndərən hesab (Depozit edəndə boş/null olur)
            $table->unsignedBigInteger('receiver_wallet_id')->nullable(); // Pulu alan hesab (Nağdlaşdırıb çıxaranda boş/null olur)
            $table->enum('type', ['deposit', 'withdraw', 'transfer']); // Əməliyyatın növü: mədaxil, məxarici, köçürmə
            $table->decimal('amount', 15, 2); // Köçürülən məbləğ (Məsələn: 50.50 AZN)
            $table->string('description')->nullable(); // Əməliyyatın şərhi (Məs: "Nahar pulu", "Hədiyyə")
            $table->timestamps();

            // Bu sətirlər verilənlər bazasına deyir ki, yuxarıdakı ID-lər "wallets" cədvəli ilə əlaqəlidir
            $table->foreign('sender_wallet_id')->references('id')->on('wallets')->onDelete('set null');
            $table->foreign('receiver_wallet_id')->references('id')->on('wallets')->onDelete('set null');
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
