<?php

declare(strict_types=1);

namespace Honed\Disable\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

final class Disable
{
    /**
     * Apply the disable scope to the builder.
     *
     * @template TModel of \Illuminate\Database\Eloquent\Model&\Honed\Disable\Contracts\Disableable
     *
     * @param  Builder<covariant TModel>  $builder
     * @param  TModel  $model
     */
    public static function builder(Builder $builder, Model $model, bool $value): void
    {
        $query = $builder->getQuery();

        $disabled = $model->getDisabledColumn();
        $disabledAt = $model->getDisabledAtColumn();
        $disabledBy = $model->getDisabledByColumn();

        match (true) {
            self::boolean() && $disabled => $query->where($model->qualifyColumn($disabled), $value),
            self::timestamp() && $disabledAt => $value
                    ? $query->whereNotNull($model->qualifyColumn($disabledAt))
                    : $query->whereNull($model->qualifyColumn($disabledAt)),
            self::user() && $disabledBy => $value
                    ? $query->whereNotNull($model->qualifyColumn($disabledBy))
                    : $query->whereNull($model->qualifyColumn($disabledBy)),
            default => null,
        };

    }

    /**
     * Get the boolean config value.
     */
    public static function boolean(): bool
    {
        return (bool) config('disable.boolean', false);
    }

    /**
     * Get the timestamp config value.
     */
    public static function timestamp(): bool
    {
        return (bool) config('disable.timestamp', false);
    }

    /**
     * Get the user config value.
     */
    public static function user(): bool
    {
        return (bool) config('disable.user', false);
    }
}
