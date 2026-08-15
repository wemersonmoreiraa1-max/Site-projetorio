<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('users');
            $table->foreignId('funcionario_id')->nullable()->constrained('users');
            $table->foreignId('service_id')->constrained('services');
            $table->dateTime('inicio');
            $table->dateTime('fim');
            $table->enum('status', ['AGENDADO','CONFIRMADO','CANCELADO','CONCLUIDO'])->default('AGENDADO');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
