<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('tenant_slug', 63)->unique();
            $table->string('tenant_domain', 253)->unique();
            $table->string('territory_name', 150);
            $table->string('territory_type', 30);
            $table->text('territory_address');
            $table->text('territory_details')->nullable();
            $table->string('plan', 30);
            $table->string('period', 20);
            $table->unsignedBigInteger('price_amount')->nullable();
            $table->string('status', 30)->default('PENDING')->index();
            $table->string('activation_status', 30)->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
