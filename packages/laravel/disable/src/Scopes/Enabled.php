<?php

declare(strict_types=1);

namespace Honed\Disable\Scopes;

use Honed\Disable\Support\Disable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * @template T of \Illuminate\Database\Eloquent\Model&\Honed\Disable\Contracts\Disableable
 *
 * @implements Scope<T>
 */
class Enabled implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     *
     * @param  Builder<covariant T>  $builder
     * @param  T  $model
     */
    public function apply(Builder $builder, Model $model): void
    {
        Disable::builder($builder, $model, false);
    }
}
