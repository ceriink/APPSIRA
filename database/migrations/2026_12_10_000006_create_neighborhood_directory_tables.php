<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('neighborhoods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('neighborhoods')->nullOnDelete();
            $table->string('type', 20);
            $table->string('name', 120);
            $table->string('address_label', 180)->nullable();
            $table->string('leader_name')->nullable();
            $table->string('leader_contact', 100)->nullable();
            $table->boolean('leader_contact_public')->default(false);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->index(['type', 'name']);
        });

        Schema::table('residents', function (Blueprint $table) {
            $table->foreignId('neighborhood_id')->nullable()->constrained()->nullOnDelete();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('directory_visible')->default(false);
            $table->boolean('directory_contact_visible')->default(false);
            $table->boolean('directory_photo_visible')->default(false);
            $table->string('directory_photo_path')->nullable();
        });

        Schema::create('neighborhood_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('neighborhood_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('category', 30);
            $table->string('title', 180);
            $table->text('description');
            $table->dateTime('starts_at')->nullable();
            $table->string('location', 180)->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->index(['neighborhood_id', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('neighborhood_events');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['directory_visible', 'directory_contact_visible', 'directory_photo_visible', 'directory_photo_path']);
        });
        Schema::table('residents', function (Blueprint $table) {
            $table->dropConstrainedForeignId('neighborhood_id');
        });
        Schema::dropIfExists('neighborhoods');
    }
};
