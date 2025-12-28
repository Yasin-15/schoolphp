<?php

namespace App\Models;

use App\Traits\BelongsToSchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payroll extends Model
{
    use HasFactory, SoftDeletes, BelongsToSchool;

    protected $table = 'payroll';

    protected $fillable = [
        'school_id', 'teacher_id', 'month', 'year', 'basic_salary',
        'allowances', 'deductions', 'bonus', 'net_salary', 'payment_date',
        'payment_method', 'transaction_id', 'status', 'remarks', 'processed_by'
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'allowances' => 'decimal:2',
        'deductions' => 'decimal:2',
        'bonus' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'payment_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::saving(function ($payroll) {
            $payroll->net_salary = $payroll->basic_salary + $payroll->allowances + $payroll->bonus - $payroll->deductions;
        });
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }
}
