<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();

            // معلومات أساسية
            $table->string('title'); // عنوان الإعلان
            $table->text('description'); // وصف السيارة
            $table->decimal('price', 10, 2); // السعر

            // مواصفات السيارة
            $table->integer('year'); // سنة الإنتاج
            $table->integer('mileage'); // عدد الكيلومترات
            $table->string('fuel_type'); // نوع الوقود (بنزين، ديزل، كهرباء)
            $table->string('transmission'); // نوع القير (عادي، أوتوماتيك)
            $table->string('color'); // اللون
            $table->string('condition'); // الحالة (جديد، مستعمل)

            // علاقات
            $table->foreignId('brand_id')->constrained()->onDelete('cascade'); // الماركة
            $table->foreignId('seller_id')->constrained('users')->onDelete('cascade'); // البائع

            // حالة السيارة
            $table->boolean('is_sold')->default(false); // هل تم بيعها؟
            $table->integer('views_count')->default(0); // عدد المشاهدات

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
