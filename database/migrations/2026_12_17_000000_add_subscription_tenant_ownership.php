<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tenantTables = [
        'admin_activity_logs',
        'cash_transactions',
        'complaint_follow_ups',
        'complaints',
        'dues',
        'dues_types',
        'dues_type_user',
        'due_payments',
        'families',
        'letter_requests',
        'local_attractions',
        'local_products',
        'neighborhood_cash_transactions',
        'neighborhood_events',
        'neighborhoods',
        'notification_preferences',
        'portal_posts',
        'push_subscriptions',
        'resident_status_histories',
        'residents',
        'village_officials',
        'village_profiles',
    ];

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->unsignedBigInteger('subscription_id')->nullable()->after('id')->index();
        });

        foreach (DB::table('subscriptions')->select('id', 'user_id')->orderBy('id')->cursor() as $subscription) {
            DB::table('users')->where('id', $subscription->user_id)->update([
                'subscription_id' => $subscription->id,
            ]);
        }

        foreach ($this->tenantTables as $name) {
            Schema::table($name, function (Blueprint $table): void {
                $table->foreignId('subscription_id')->nullable()->constrained()->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach (array_reverse($this->tenantTables) as $name) {
            Schema::table($name, function (Blueprint $table): void {
                $table->dropConstrainedForeignId('subscription_id');
            });
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex('users_subscription_id_index');
            $table->dropColumn('subscription_id');
        });
    }
};
