<?php

namespace App\Models;

use App\Traits\BelongsToSchool;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use HasFactory, SoftDeletes, BelongsToSchool;

    protected $fillable = [
        'school_id',
        'title',
        'message',
        'type',
        'target_audience',
        'target_ids',
        'send_email',
        'send_sms',
        'scheduled_at',
        'status',
        'created_by',
    ];

    protected $casts = [
        'target_ids' => 'array',
        'send_email' => 'boolean',
        'send_sms' => 'boolean',
        'scheduled_at' => 'datetime',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    // Scopes
    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }
}
