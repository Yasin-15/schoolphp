<?php

namespace App\Models;

use App\Traits\BelongsToSchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use HasFactory, SoftDeletes, BelongsToSchool;

    protected $fillable = [
        'school_id',
        'user_id',
        'employee_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'address',
        'photo',
        'qualification',
        'specialization',
        'joining_date',
        'salary',
        'employment_type',
        'status',
        'blood_group',
        'emergency_contact_name',
        'emergency_contact_phone',
        'documents',
        'notes',
        'temp_password',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'joining_date' => 'date',
        'salary' => 'decimal:2',
        'documents' => 'array',
    ];

    protected $appends = ['full_name'];

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classesAsTeacher()
    {
        return $this->hasMany(ClassModel::class, 'class_teacher_id');
    }

    public function managedClasses()
    {
        return $this->hasMany(ClassModel::class, 'class_teacher_id');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'class_subject')
            ->withPivot('class_id', 'academic_year')
            ->withTimestamps();
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class);
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
