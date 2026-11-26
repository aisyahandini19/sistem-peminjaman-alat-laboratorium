<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ruang_laboratorium', function (Blueprint $table) {
            $table->string('kelas')->nullable()->after('nama_ruang');
        });
    }

    public function down(): void
    {
        Schema::table('ruang_laboratorium', function (Blueprint $table) {
            $table->dropColumn('kelas');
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
