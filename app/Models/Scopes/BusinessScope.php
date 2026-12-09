<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class BusinessScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $user = auth()->user();

        // Guest / queue / artisan: scope apply nahi hota. Wahan explicit where lagao.
        if (! $user || $user->isSuperAdmin()) {
            return;
        }

        $builder->where($model->qualifyColumn('business_id'), $user->business_id);
    }
}
