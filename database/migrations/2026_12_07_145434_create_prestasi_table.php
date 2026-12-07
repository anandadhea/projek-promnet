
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
        Schema::create('prestasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_prestasi');
            $table->string('jenis');
            $table->string('tingkat')->nullable();
            $table->string('peringkat')->nullable();
            $table->string('penyelenggara')->nullable();
            $table->date('tanggal');
            $table->text('deskripsi')->nullable();
            $table->string('bukti')->nullable();
            $table->string('status')->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestasi');
    }
};
