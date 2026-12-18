<?php

namespace App\Services;

use App\Models\Dues;
use App\Models\DuesType;
use App\Models\Subscription;
use App\Models\User;
use App\Notifications\DuesNotice;
use App\Support\TenantContext;
use Illuminate\Support\Facades\DB;

class DuesBillingService
{
    public function __construct(private readonly NotificationDeliveryService $notifications) {}

    public function runDaily(): array
    {
        $results = ['issued' => 0, 'reminders' => 0, 'overdue' => 0];
        $subscriptionIds = Subscription::query()
            ->where('status', 'ACTIVE_DEMO')
            ->where(function ($query): void {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->prepend(null);

        foreach ($subscriptionIds as $subscriptionId) {
            $tenantResults = TenantContext::runFor($subscriptionId, fn (): array => [
                'issued' => $this->issueCurrentBills(),
                'reminders' => $this->sendUpcomingReminders(),
                'overdue' => $this->sendOverdueNotices(),
            ]);

            foreach ($results as $key => $count) {
                $results[$key] += $tenantResults[$key];
            }
        }

        return $results;
    }

    public function issueCurrentBills(): int
    {
        $created = 0;
        DuesType::where('is_active', true)->orderBy('id')->chunkById(50, function ($types) use (&$created): void {
            foreach ($types as $type) {
                $periodStart = $type->periodStart();
                $periodKey = $type->periodKey();
                $dueDate = $type->dueDateForPeriod($periodStart);
                $recipients = $type->target_scope === 'all'
                    ? User::forCurrentTenant()->where('role', 'warga')->get()
                    : $type->users()->where('role', 'warga')->get();

                foreach ($recipients as $recipient) {
                    $wasCreated = DB::transaction(function () use ($type, $periodStart, $periodKey, $dueDate, $recipient): bool {
                        $due = Dues::firstOrCreate(
                            [
                                'dues_type_id' => $type->id,
                                'user_id' => $recipient->id,
                                'period_key' => $periodKey,
                            ],
                            [
                                'month_year' => $periodStart->format('Y-m'),
                                'amount' => $type->amount,
                                'status' => 'unpaid',
                                'due_date' => $dueDate->toDateString(),
                            ],
                        );

                        if ($due->wasRecentlyCreated) {
                            $notice = new DuesNotice(
                                'Tagihan baru: '.$type->name,
                                'Tagihan '.number_format($due->amount, 0, ',', '.').' untuk periode '.$periodKey.' jatuh tempo '.$dueDate->translatedFormat('d F Y').'.',
                                route('warga.dues.index'),
                                'dues',
                            );
                            $this->notifications->sendToUser($recipient, $notice, $notice->notificationType(), $notice->pushPayload());
                        }

                        return $due->wasRecentlyCreated;
                    });
                    $created += (int) $wasCreated;
                }
            }
        });

        return $created;
    }

    public function sendUpcomingReminders(): int
    {
        $count = 0;
        $today = now()->startOfDay();
        Dues::with(['user', 'dueType'])
            ->where('status', 'unpaid')
            ->whereNull('reminder_notified_at')
            ->whereBetween('due_date', [$today->copy()->addDay()->toDateString(), $today->copy()->addDays(3)->toDateString()])
            ->chunkById(100, function ($dues) use (&$count): void {
                foreach ($dues as $due) {
                    $sent = DB::transaction(function () use ($due): bool {
                        $locked = Dues::whereKey($due->id)->lockForUpdate()->first();
                        if (! $locked || $locked->status !== 'unpaid' || $locked->reminder_notified_at) {
                            return false;
                        }

                        $notice = new DuesNotice(
                            'Pengingat jatuh tempo tagihan',
                            'Tagihan '.($locked->dueType?->name ?? 'iuran').' sebesar Rp '.number_format($locked->amount, 0, ',', '.').' jatuh tempo '.$locked->due_date->translatedFormat('d F Y').'.',
                            route('warga.dues.index'),
                            'due_reminder',
                        );
                        $this->notifications->sendToUser($locked->user, $notice, $notice->notificationType(), $notice->pushPayload());
                        $locked->update(['reminder_notified_at' => now()]);

                        return true;
                    });
                    $count += (int) $sent;
                }
            });

        return $count;
    }

    public function sendOverdueNotices(): int
    {
        $count = 0;
        Dues::with(['user', 'dueType'])
            ->where('status', 'unpaid')
            ->whereNull('overdue_notified_at')
            ->whereDate('due_date', '<', now()->toDateString())
            ->chunkById(100, function ($dues) use (&$count): void {
                foreach ($dues as $due) {
                    $sent = DB::transaction(function () use ($due): bool {
                        $locked = Dues::whereKey($due->id)->lockForUpdate()->first();
                        if (! $locked || $locked->status !== 'unpaid' || $locked->overdue_notified_at) {
                            return false;
                        }

                        $notice = new DuesNotice(
                            'Tagihan belum dibayar',
                            'Tagihan '.($locked->dueType?->name ?? 'iuran').' sebesar Rp '.number_format($locked->amount, 0, ',', '.').' telah melewati jatuh tempo.',
                            route('warga.dues.index'),
                            'due_reminder',
                        );
                        $this->notifications->sendToUser($locked->user, $notice, $notice->notificationType(), $notice->pushPayload());
                        $locked->update(['overdue_notified_at' => now()]);

                        return true;
                    });
                    $count += (int) $sent;
                }
            });

        return $count;
    }
}
