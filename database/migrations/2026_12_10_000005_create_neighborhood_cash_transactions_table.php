<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('neighborhood_cash_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 10);
            $table->string('category', 120);
            $table->unsignedBigInteger('amount');
            $table->text('description');
            $table->text('public_note')->nullable();
            $table->boolean('is_public')->default(false);
            $table->string('attachment')->nullable();
            $table->date('transacted_on')->index();
            $table->timestamps();
            $table->index(['type', 'transacted_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('neighborhood_cash_transactions');
    }
};
