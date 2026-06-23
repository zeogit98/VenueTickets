<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('seat_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status')->default('available'); // available, reserved, paid, cancelled
            $table->decimal('price', 10, 2)->nullable();
            $table->string('stripe_payment_id')->nullable();
            $table->string('qr_code_path')->nullable();
            $table->string('pdf_ticket_path')->nullable();
            $table->boolean('is_for_resale')->default(false);
            $table->decimal('resale_price', 10, 2)->nullable();
            $table->timestamp('resale_listed_at')->nullable();
            $table->string('verification_token')->nullable()->unique();
            $table->timestamps();

            $table->unique(['event_id', 'seat_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
