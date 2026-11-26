
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pengembalian', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pengembalian_id')
                  ->constrained('pengembalian')
                  ->cascadeOnUpdate()
                  ->cascadeOnDelete();

            $table->foreignId('detail_peminjaman_id')
                  ->constrained('detail_peminjaman')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            $table->unsignedInteger('jumlah_dikembalikan')->default(1);
            $table->string('kondisi', 50)->default('baik');
            $table->string('foto_kondisi')->nullable();
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pengembalian');
    }
};
