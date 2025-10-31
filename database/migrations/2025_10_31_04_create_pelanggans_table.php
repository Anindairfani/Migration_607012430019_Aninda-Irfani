<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id(); 
            $table->string('nama');
            $table->text('alamat')->nullable(); 
            $table->string('email')->unique(); 
            $table->string('no_telepon')->nullable(); 
            $table->timestamps(); 
        });
    }

    /**
     * Hapus tabel jika di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggans');
    }
};
