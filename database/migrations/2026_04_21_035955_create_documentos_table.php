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
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descricao')->nullable();
            $table->enum('categoria', ['exame', 'certificado', 'atestado', 'contrato', 'outro']);
            $table->string('arquivo_path');
            $table->string('arquivo_nome');
            $table->string('arquivo_tipo');
            $table->integer('arquivo_tamanho');
            $table->date('data_emissao')->nullable();
            $table->date('data_validade')->nullable();
            $table->enum('status', ['ativo', 'expirado', 'pendente'])->default('ativo');
            $table->foreignId('funcionario_id')->constrained()->onDelete('cascade');
            $table->foreignId('empresa_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('admin_id')->nullable()->constrained('admins')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
