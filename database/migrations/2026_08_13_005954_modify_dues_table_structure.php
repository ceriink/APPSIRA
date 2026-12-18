<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $legacyPeriods = Schema::hasColumn('dues', 'month') && Schema::hasColumn('dues', 'year')
            ? DB::table('dues')->select('id', 'month', 'year', 'payment_date')->get()
            : collect();

        Schema::table('dues', function (Blueprint $table) {
            if (! Schema::hasColumn('dues', 'month_year')) {
                $table->string('month_year')->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('dues', 'status')) {
                $table->enum('status', ['unpaid', 'paid'])->default('paid')->after('amount');
            }
        });

        $months = [
            'januari' => '01', 'februari' => '02', 'maret' => '03', 'april' => '04',
            'mei' => '05', 'juni' => '06', 'juli' => '07', 'agustus' => '08',
            'september' => '09', 'oktober' => '10', 'november' => '11', 'desember' => '12',
            'january' => '01', 'february' => '02', 'march' => '03', 'may' => '05',
            'june' => '06', 'july' => '07', 'august' => '08', 'october' => '10',
            'december' => '12',
        ];
        foreach ($legacyPeriods as $period) {
            $month = trim((string) $period->month);
            $monthNumber = ctype_digit($month) ? str_pad($month, 2, '0', STR_PAD_LEFT) : ($months[mb_strtolower($month)] ?? null);
            if ($monthNumber && (int) $monthNumber >= 1 && (int) $monthNumber <= 12) {
                DB::table('dues')->where('id', $period->id)->update([
                    'month_year' => sprintf('%04d-%02d', (int) $period->year, (int) $monthNumber),
                    'status' => 'paid',
                ]);
            } elseif ($period->payment_date) {
                DB::table('dues')->where('id', $period->id)->update([
                    'month_year' => date('Y-m', strtotime($period->payment_date)),
                    'status' => 'paid',
                ]);
            }
        }

        Schema::table('dues', function (Blueprint $table) {
            if (Schema::hasColumn('dues', 'month')) {
                $table->dropColumn('month');
            }
            if (Schema::hasColumn('dues', 'year')) {
                $table->dropColumn('year');
            }
            $table->string('month_year')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('dues', function (Blueprint $table) {
            $table->string('month')->nullable();
            $table->string('year')->nullable();
            $table->dropColumn(['month_year', 'status']);
        });
    }
};
