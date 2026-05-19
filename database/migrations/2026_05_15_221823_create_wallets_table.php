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
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Bu hesabı istifadəçiyə bağlayırıq
            $table->string('account_number')->unique(); // Professional bank hesabı nömrəsi (Məs: ACC100024)
            $table->decimal('balance', 15, 2)->default(0.00); // Balans (Standart olaraq 0.00 AZN)
            $table->decimal('daily_limit', 10, 2)->default(1000.00); // Günlük köçürmə limiti (Məs: 1000 AZN)
            $table->string('pin_code', 4)->default('1234'); // Təhlükəsizlik üçün 4 rəqəmli PİN (Standart: 1234)
            $table->boolean('is_blocked')->default(false); // Hesabın bloklanma statusu (Standart: Bloklu deyil)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
