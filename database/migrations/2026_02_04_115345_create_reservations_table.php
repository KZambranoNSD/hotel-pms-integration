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
        Schema::create('reservations', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('hotel_id')->constrained()->cascadeOnDelete();
            $table->string('pms_reservation_id');
            $table->string('pms_resource_id');
            $table->string('guest_name');
            $table->date('arrival_date');
            $table->date('departure_date');
            $table->string('status');
            $table->timestamps();

            $table->unique(['hotel_id', 'pms_reservation_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
