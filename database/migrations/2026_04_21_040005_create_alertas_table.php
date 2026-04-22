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
        Schema::create('alertas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descricao');
            $table->enum('tipo', ['documento_vencendo', 'certificado_expirando', 'exame_pendente', 'contato_empresa', 'outro']);
            $table->enum('prioridade', ['baixa', 'media', 'alta', 'urgente'])->default('media');
            $table->date('data_alerta');
            $table->date('data_limite')->nullable();
            $table->enum('status', ['pendente', 'em_andamento', 'resolvido', 'ignorado'])->default('pendente');
            $table->foreignId('funcionario_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('empresa_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('documento_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('admin_responsavel_id')->nullable()->constrained('admins')->onDelete('set null');
            $table->text('observacoes')->nullable();
            $table->timestamp('data_resolucao')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alertas');
    }
};
