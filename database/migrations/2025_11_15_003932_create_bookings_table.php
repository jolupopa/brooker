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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->string('booking_code')->unique();
            $table->string('pickup_location');
            $table->string('delivery_location');
            $table->text('description');
            $table->unsignedSmallInteger('weight_kg');
            $table->timestamp('required_pickup_date')->nullable();
            $table->enum('status', ['pendiente', 'en_ruta', 'entregado', 'cerrado', 'cancelado'])->default('pendiente');
            $table->text('tracking_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
