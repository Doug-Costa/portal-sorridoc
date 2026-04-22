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
        Schema::create('funcionarios', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('cpf')->unique();
            $table->string('rg')->nullable();
            $table->string('data_nascimento');
            $table->string('telefone');
            $table->string('email')->nullable();
            $table->text('endereco');
            $table->string('numero');
            $table->string('complemento')->nullable();
            $table->string('bairro');
            $table->string('cidade');
            $table->string('estado', 2);
            $table->string('cep');
            $table->enum('classificacao', ['avulso', 'autonomo', 'clt'])->default('avulso');
            $table->enum('status', ['ativo', 'inativo', 'desligado'])->default('ativo');
            $table->foreignId('empresa_id')->nullable()->constrained()->onDelete('set null');
            $table->date('data_admissao')->nullable();
            $table->date('data_desligamento')->nullable();
            $table->string('cargo')->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('funcionarios');
    }
};
