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
        Schema::table('funcionarios', function (Blueprint $table) {
            $table->index('data_nascimento');
            $table->index('status');
        });

        Schema::table('admins', function (Blueprint $table) {
            $table->index('role');
            $table->index('active');
        });

        Schema::table('empresas', function (Blueprint $table) {
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('funcionarios', function (Blueprint $table) {
            $table->dropIndex(['data_nascimento']);
            $table->dropIndex(['status']);
        });

        Schema::table('admins', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['active']);
        });

        Schema::table('empresas', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });
    }
};
