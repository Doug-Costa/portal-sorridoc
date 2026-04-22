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
        Schema::table('empresas', function (Blueprint $table) {
            $table->string('password')->after('email')->nullable();
        });

        // Set default password for existing companies
        \App\Models\Empresa::all()->each(function ($empresa) {
            $empresa->update(['password' => \Illuminate\Support\Facades\Hash::make('sorrimed123')]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('empresas', function (Blueprint $table) {
            $table->dropColumn('password');
        });
    }
};
