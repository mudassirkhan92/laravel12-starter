<?php

namespace App\Models\Concerns;

use App\Models\Business;
use App\Models\Scopes\BusinessScope;

// Product, Order, Invoice... jis model ko isolate karna ho usme `use BelongsToBusiness;`
// aur uski table mein business_id column (foreignId) rakho.
trait BelongsToBusiness
{
    protected static function bootBelongsToBusiness(): void
    {
        static::addGlobalScope(new BusinessScope);

        static::creating(function ($model) {
            $user = auth()->user();

            // Non-superadmin ke liye hamesha apna business_id (request se forge nahi ho sakta)
            if ($user && ! $user->isSuperAdmin()) {
                $model->business_id = $user->business_id;
            }
        });
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
