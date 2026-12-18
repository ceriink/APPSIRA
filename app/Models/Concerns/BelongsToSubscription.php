<?php

namespace App\Models\Concerns;

use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait BelongsToSubscription
{
    protected static function bootBelongsToSubscription(): void
    {
        static::addGlobalScope('subscription', function (Builder $builder): void {
            $builder->where(
                $builder->getModel()->qualifyColumn('subscription_id'),
                TenantContext::subscriptionId(),
            );
        });

        static::creating(function (Model $model): void {
            $subscriptionId = TenantContext::subscriptionId();
            abort_if($subscriptionId === 0, 404);
            $model->setAttribute('subscription_id', $subscriptionId);
        });
    }
}
