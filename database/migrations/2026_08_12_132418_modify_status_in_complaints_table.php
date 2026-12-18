<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            // Mengubah tipe kolom menjadi string biasa agar tidak dibatasi
            $table->string('status', 20)->change();
        });
    }

    public function down(): void
    {
        //
    }
};
