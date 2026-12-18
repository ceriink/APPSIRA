<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dues_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('amount');
            $table->string('period', 12);
            $table->unsignedTinyInteger('due_day');
            $table->unsignedTinyInteger('due_month')->nullable();
            $table->string('target_scope', 12)->default('all');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('dues_type_user', function (Blueprint $table) {
            $table->foreignId('dues_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['dues_type_id', 'user_id']);
        });

        Schema::table('dues', function (Blueprint $table) {
            $table->foreignId('dues_type_id')->nullable()->constrained()->nullOnDelete();
            $table->string('period_key', 20)->nullable();
            $table->date('due_date')->nullable();
            $table->timestamp('reminder_notified_at')->nullable();
            $table->timestamp('overdue_notified_at')->nullable();
            $table->string('status')->default('unpaid')->change();
        });

        DB::table('dues')->orderBy('id')->chunkById(200, function ($dues): void {
            foreach ($dues as $due) {
                $period = $due->month_year ?: date('Y-m', strtotime($due->created_at ?? 'now'));
                $updates = ['period_key' => $period];
                if (! $due->due_date && preg_match('/^\d{4}-\d{2}$/', $period)) {
                    $updates['due_date'] = date('Y-m-t', strtotime($period.'-01'));
                }
                DB::table('dues')->where('id', $due->id)->update($updates);
            }
        });

        Schema::table('dues', function (Blueprint $table) {
            $table->unique(['dues_type_id', 'user_id', 'period_key'], 'dues_type_user_period_unique');
        });

        Schema::create('due_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dues_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('amount');
            $table->string('proof_path');
            $table->string('reference')->nullable();
            $table->string('payment_method', 20)->default('manual');
            $table->string('gateway_reference')->nullable();
            $table->string('status', 20)->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamp('submitted_at');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->index(['dues_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('due_payments');
        Schema::table('dues', function (Blueprint $table) {
            $table->dropUnique('dues_type_user_period_unique');
        });
        DB::table('dues')->where('status', 'pending')->update(['status' => 'unpaid']);
        Schema::table('dues', function (Blueprint $table) {
            $table->string('status')->default('unpaid')->change();
            $table->dropConstrainedForeignId('dues_type_id');
            $table->dropColumn(['period_key', 'due_date', 'reminder_notified_at', 'overdue_notified_at']);
        });
        Schema::dropIfExists('dues_type_user');
        Schema::dropIfExists('dues_types');
    }
};
