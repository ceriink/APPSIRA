<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portal_posts', function (Blueprint $table) {
            $table->string('attachment_path')->nullable();
        });

        Schema::table('residents', function (Blueprint $table) {
            $table->string('birth_place')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('occupation')->nullable();
            $table->string('family_role')->nullable();
            $table->string('status', 20)->default('aktif');
            $table->timestamp('status_changed_at')->nullable();
        });

        Schema::create('resident_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resident_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('from_status', 20)->nullable();
            $table->string('to_status', 20);
            $table->timestamp('changed_at')->index();
            $table->timestamps();
        });

        Schema::table('letter_requests', function (Blueprint $table) {
            $table->string('status')->default('waiting')->change();
            $table->string('official_number')->nullable();
            $table->text('rejection_note')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->string('supporting_document_path')->nullable();
        });

        DB::table('letter_requests')->where('status', 'pending')->update(['status' => 'waiting']);
        DB::table('letter_requests')->where('status', 'approved')->update(['status' => 'ready_print']);

        Schema::table('complaints', function (Blueprint $table) {
            $table->string('category')->default('Umum');
            $table->text('admin_reply')->nullable();
        });

        DB::table('complaints')->whereIn('status', ['pending', 'Pending'])->update(['status' => 'diterima']);
        DB::table('complaints')->whereIn('status', ['process', 'diproses'])->update(['status' => 'diproses']);
        DB::table('complaints')->whereIn('status', ['resolved', 'selesai'])->update(['status' => 'selesai']);

        Schema::create('complaint_follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('complaint_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 20);
            $table->text('reply')->nullable();
            $table->timestamps();
        });

        Schema::table('dues', function (Blueprint $table) {
            $table->date('payment_date')->nullable()->change();
        });
        DB::table('dues')->orderBy('id')->chunkById(200, function ($dues): void {
            foreach ($dues as $due) {
                $isValidPeriod = is_string($due->month_year)
                    && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $due->month_year) === 1;
                $updates = [];

                if (! $isValidPeriod) {
                    $date = $due->payment_date ?? $due->created_at;
                    if (! $date) {
                        throw new RuntimeException("Tagihan {$due->id} tidak memiliki periode atau tanggal untuk migrasi.");
                    }
                    $updates['month_year'] = date('Y-m', strtotime($date));
                }
                if ($due->payment_date && $due->status === 'unpaid') {
                    $updates['status'] = 'paid';
                }
                if ($updates) {
                    DB::table('dues')->where('id', $due->id)->update($updates);
                }
            }
        });

        Schema::create('cash_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('dues_id')->nullable()->unique()->constrained()->cascadeOnDelete();
            $table->string('type', 10);
            $table->string('category', 120);
            $table->unsignedBigInteger('amount');
            $table->text('description');
            $table->text('public_note')->nullable();
            $table->boolean('is_public')->default(false);
            $table->string('attachment')->nullable();
            $table->date('transacted_on')->index();
            $table->timestamps();
        });

        DB::table('dues')->where('status', 'paid')->whereNotNull('payment_date')->orderBy('id')->chunkById(200, function ($dues): void {
            $transactions = [];
            foreach ($dues as $due) {
                $transactions[] = [
                    'dues_id' => $due->id,
                    'type' => 'income',
                    'category' => 'Iuran warga',
                    'amount' => $due->amount,
                    'description' => 'Pembayaran iuran periode '.$due->month_year,
                    'transacted_on' => $due->payment_date,
                    'created_at' => $due->created_at ?? now(),
                    'updated_at' => now(),
                ];
            }
            if ($transactions) {
                DB::table('cash_transactions')->insert($transactions);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_transactions');
        DB::table('dues')->whereNull('payment_date')->orderBy('id')->chunkById(200, function ($dues): void {
            foreach ($dues as $due) {
                DB::table('dues')->where('id', $due->id)->update([
                    'payment_date' => $due->month_year.'-01',
                ]);
            }
        });
        Schema::table('dues', function (Blueprint $table) {
            $table->date('payment_date')->nullable(false)->change();
        });
        Schema::dropIfExists('complaint_follow_ups');
        Schema::dropIfExists('resident_status_histories');
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn(['category', 'admin_reply']);
        });
        Schema::table('letter_requests', function (Blueprint $table) {
            $table->dropColumn(['official_number', 'rejection_note', 'verified_at', 'supporting_document_path']);
        });
        Schema::table('residents', function (Blueprint $table) {
            $table->dropColumn(['birth_place', 'birth_date', 'occupation', 'family_role', 'status', 'status_changed_at']);
        });
        Schema::table('portal_posts', function (Blueprint $table) {
            $table->dropColumn('attachment_path');
        });
    }
};
