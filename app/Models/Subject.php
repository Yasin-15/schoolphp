<?php

namespace App\Models;

use App\Traits\BelongsToSchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subject extends Model
{
    use HasFactory, SoftDeletes, BelongsToSchool;

    protected $fillable = ['school_id', 'name', 'code', 'description', 'credits', 'type', 'status'];

    protected $casts = ['credits' => 'integer'];

    public function classes()
    {
        return $this->belongsToMany(ClassModel::class, 'class_subject')
            ->withPivot('teacher_id', 'academic_year')
            ->withTimestamps();
    }

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'class_subject')
            ->withPivot('class_id', 'academic_year')
            ->withTimestamps();
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
