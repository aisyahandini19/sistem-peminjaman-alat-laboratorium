
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alat', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            $table->string('kode_alat', 50)->unique();
            $table->string('nama_alat', 150);
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('stok')->default(0);
            $table->string('kondisi', 50)->default('baik');
            $table->string('status', 50)->default('tersedia');
            $table->string('foto')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat');
    }
};
