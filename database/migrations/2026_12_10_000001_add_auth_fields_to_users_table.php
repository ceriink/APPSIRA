<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'username')) {
                $table->string('username')->nullable()->unique()->after('email');
            }

            if (! Schema::hasColumn('users', 'resident_id')) {
                $table->foreignId('resident_id')->nullable()->unique()->after('nik')->constrained()->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        $hasResidentForeignKey = collect(Schema::getForeignKeys('users'))->contains(
            fn (array $foreignKey): bool => ($foreignKey['columns'] ?? []) === ['resident_id']
                && ($foreignKey['foreign_table'] ?? null) === 'residents',
        );

        if ($hasResidentForeignKey) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('resident_id');
            });
        }

        if (Schema::hasColumn('users', 'username')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(['username']);
                $table->dropColumn('username');
            });
        }
    }
};
