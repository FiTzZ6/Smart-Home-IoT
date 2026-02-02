<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('iot_logs', function (Blueprint $table) {
            $table->id();

            $table->float('suhu')->nullable();
            $table->float('kelembapan')->nullable();
            $table->integer('gas_analog')->nullable();


            $table->string('status_suhu')->default('AMAN');
            $table->string('status_gas')->default('AMAN');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iot_logs');
    }
};
