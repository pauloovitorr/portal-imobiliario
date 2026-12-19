<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('anunciante_perfis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('perfil', 20); // proprietario | corretor | empresa

            // Documentos e dados conforme o perfil (normalizados, sem máscara)
            $table->string('cpf', 11)->nullable();
            $table->string('cnpj', 14)->nullable();
            $table->string('razao_social', 160)->nullable();
            $table->string('creci', 30)->nullable();
            $table->char('creci_uf', 2)->nullable();

            $table->timestamps();

            // 1 perfil de anunciante por usuário 
            $table->unique('user_id');

            // Evita duplicidade do mesmo documento no mesmo perfil
            $table->unique(['perfil', 'cpf']);
            $table->unique(['perfil', 'cnpj']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anunciante_perfis');
    }
};
