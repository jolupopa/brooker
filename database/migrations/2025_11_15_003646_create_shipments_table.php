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
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->onDelete('cascade');
            $table->string('origin');
            $table->string('destination');
            $table->string('cargo_type');
            $table->decimal('weight', 10, 2);
            $table->date('date_pickup');
            $table->foreignId('vehicle_id')->nullable()->constrained()->onDelete('set null'); // Vehículo asignado
            $table->string('tracking_code')->unique();
            $table->text('notes')->nullable();
            $table->enum('status', ['publicado', 'reservado', 'en_transito', 'completado', 'cancelado'])->default('publicado');
            $table->text('current_location')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
