<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nome',200);
            $table->string('email')->unique();
            $table->string('telefone')->nullable();
            $table->string('cpf')->nullable();
            $table->string('password');
            $table->enum('role', ['CLIENTE','FUNCIONARIO','ADMIN'])->default('CLIENTE');
            $table->boolean('ativo')->default(true);
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
