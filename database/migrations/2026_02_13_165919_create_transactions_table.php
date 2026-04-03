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
            $table->foreignId('barbers_id');
            $table->foreignId('services_id');
            $table->string('customer_name');
            $table->date('bookingDate');
            $table->time('bookingTime');
            $table->enum('status', ['Pending', 'In Progress', 'Done', 'Canceled'])->default('Pending');
            $table->timestamps();
        });
    }

    /**s
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
