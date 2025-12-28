<?php

namespace App\Models;

use App\Traits\BelongsToSchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClassModel extends Model
{
    use HasFactory, SoftDeletes, BelongsToSchool;

    protected $table = 'classes';

    protected $fillable = [
        'school_id',
        'name',
        'section',
        'capacity',
        'room_number',
        'class_teacher_id',
        'description',
        'status',
    ];

    protected $casts = [
        'capacity' => 'integer',
    ];

    protected $appends = ['full_name'];

    public function getFullNameAttribute()
    {
        return $this->section ? "{$this->name} - {$this->section}" : $this->name;
    }

    // Relationships
    public function classTeacher()
    {
        return $this->belongsTo(Teacher::class, 'class_teacher_id');
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'class_student', 'class_id', 'student_id')
            ->withPivot('academic_year', 'roll_number', 'enrollment_date', 'status')
            ->withTimestamps();
    }

    public function currentStudents()
    {
        return $this->belongsToMany(Student::class, 'class_student', 'class_id', 'student_id')
            ->wherePivot('status', 'active')
            ->wherePivot('academic_year', config('school.current_academic_year', date('Y')))
            ->withPivot('academic_year', 'roll_number', 'enrollment_date', 'status')
            ->withTimestamps();
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'class_subject', 'class_id', 'subject_id')
            ->withPivot('teacher_id', 'academic_year')
            ->withTimestamps();
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class);
    }

    public function feeStructures()
    {
        return $this->hasMany(FeeStructure::class);
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
