<?php

namespace App\Traits;

trait NullifyMorphsOnDelete
{
    public static function bootNullifyMorphsOnDelete()
    {
        static::deleting(function ($model) {
            foreach ($model->nullifyMorphs ?? [] as $morph) {
                if (! method_exists($model, $morph)) {
                    continue; // por si el método no existe
                }

                $relation = $model->{$morph}();

                // nullificar en lote
                $relation->update([
                    $relation->getForeignKeyName() => null,
                    $relation->getMorphType() => null,
                ]);
            }
        });
    }
}
