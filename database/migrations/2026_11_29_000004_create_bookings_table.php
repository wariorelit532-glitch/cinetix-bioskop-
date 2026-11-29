<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 20)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('showtime_id')->constrained('showtimes')->onDelete('cascade');
            $table->string('customer_name', 100);
            $table->string('customer_email', 150);
            $table->string('customer_phone', 30);
            $table->integer('total_seats');
            $table->decimal('total_price', 12, 2);
            $table->string('payment_method', 50)->default('QRIS');
            $table->enum('payment_status', ['PAID', 'PENDING', 'CANCELLED'])->default('PAID');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
