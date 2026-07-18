<?php

namespace App\Traits;

use App\Models\Shop;
use App\Scopes\TenantScope;
use Illuminate\Support\Facades\Auth;

trait BelongsToTenant
{
    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model) {
            if (Auth::check() && Auth::user()->shop_id !== null) {
                if (empty($model->shop_id)) {
                    $model->shop_id = Auth::user()->shop_id;
                }
            }
        });
    }

    /**
     * Get the shop that owns this record.
     */
    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}
