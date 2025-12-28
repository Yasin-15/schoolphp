<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToSchool
{
    /**
     * Boot the trait.
     */
    protected static function bootBelongsToSchool()
    {
        // Automatically scope all queries by the current school
        static::addGlobalScope('school', function (Builder $builder) {
            if (auth()->check() && auth()->user()->school_id) {
                $builder->where('school_id', auth()->user()->school_id);
            }
        });

        // Automatically set school_id when creating
        static::creating(function ($model) {
            if (auth()->check() && auth()->user()->school_id && !$model->school_id) {
                $model->school_id = auth()->user()->school_id;
            }
        });
    }

    /**
     * Get the school that owns the model.
     */
    public function school()
    {
        return $this->belongsTo(\App\Models\School::class);
    }

    /**
     * Scope a query to only include models for a specific school.
     */
    public function scopeForSchool($query, $schoolId)
    {
        return $query->where('school_id', $schoolId);
    }
}
