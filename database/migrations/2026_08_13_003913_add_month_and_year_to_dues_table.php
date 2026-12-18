<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dues', function (Blueprint $table) {
            if (! Schema::hasColumn('dues', 'month')) {
                $table->string('month')->after('user_id');
            }
            if (! Schema::hasColumn('dues', 'year')) {
                $table->string('year')->after('month');
            }
        });
    }

    public function down(): void
    {
        Schema::table('dues', function (Blueprint $table) {
            $table->dropColumn(['month', 'year']);
        });
    }
};
