<?php

namespace App\Models;

use App\Traits\BelongsToSchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeeStructure extends Model
{
    use HasFactory, SoftDeletes, BelongsToSchool;

    protected $fillable = [
        'school_id', 'class_id', 'academic_year', 'fee_type', 'amount',
        'frequency', 'due_date', 'description', 'status'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'due_date' => 'date',
    ];

    public function class()
    {
        return $this->belongsTo(ClassModel::class);
    }

    public function payments()
    {
        return $this->hasMany(FeePayment::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
