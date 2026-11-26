
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alat', function (Blueprint $table) {
            $table->foreignId('ruang_id')
                ->nullable()
                ->after('category_id')
                ->constrained('ruang_laboratorium')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('alat', function (Blueprint $table) {
            $table->dropForeign(['ruang_id']);
            $table->dropColumn('ruang_id');
        });
    }
    public function index()
    {
    $ruangLaboratorium = \App\Models\RuangLaboratorium::withCount('alat')
        ->latest()
        ->paginate(10);

    return view('ruang-laboratorium.index', compact('ruangLaboratorium'));
    }
};
