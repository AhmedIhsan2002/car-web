<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained()->onDelete('cascade'); // السيارة المباعة
            $table->foreignId('seller_id')->constrained('users')->onDelete('cascade'); // البائع
            $table->decimal('amount', 10, 2); // قيمة العمولة
            $table->enum('status', ['pending', 'paid'])->default('pending'); // حالة الدفع
            $table->timestamp('paid_at')->nullable(); // تاريخ الدفع
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commissions');
    }
};
