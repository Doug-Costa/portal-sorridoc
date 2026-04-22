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
        Schema::create('chamados', function (Blueprint $table) {
            $table->id();
            $table->string('protocolo')->unique();
            $table->string('assunto');
            $table->text('descricao');
            $table->enum('tipo', ['solicitacao_documento', 'duvida', 'problema_tecnico', 'outro']);
            $table->enum('status', ['aberto', 'em_andamento', 'resolvido', 'fechado'])->default('aberto');
            $table->enum('prioridade', ['baixa', 'media', 'alta', 'urgente'])->default('media');
            $table->foreignId('empresa_id')->constrained()->onDelete('cascade');
            $table->foreignId('funcionario_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('admin_responsavel_id')->nullable()->constrained('admins')->onDelete('set null');
            $table->text('resposta')->nullable();
            $table->timestamp('data_resposta')->nullable();
            $table->timestamp('data_fechamento')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chamados');
    }
};
