<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('type')->nullable(); // نوع النبات
            $table->string('location')->nullable(); // موقع النبات (داخلي/خارجي/شرفة)
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->date('planted_at')->nullable(); // تاريخ الزراعة
            $table->date('last_watered_at')->nullable(); // آخر ري
            $table->integer('watering_frequency')->default(3); // كل كم يوم يحتاج ري
            $table->enum('health_status', ['excellent', 'good', 'fair', 'poor'])->default('good');
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plants');
    }
};
