<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Salinan unggahan untuk hosting yang disknya tidak permanen. Isi dipecah per bagian
        // (base64) agar tidak melewati batas ukuran satu baris di database.
        Schema::create('berkas_simpanan', function (Blueprint $table) {
            $table->id();
            $table->string('disk', 16);
            $table->string('path', 191);
            $table->unsignedSmallInteger('bagian');
            $table->mediumText('isi');
            $table->unique(['disk', 'path', 'bagian']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berkas_simpanan');
    }
};
