<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Bill extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'amount',
        'paid_amount',
        'remaining_amount',
        'start_date',
        'end_date',
        'status',
        'student_id',
        'service_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date'
    ];


    // For UUID
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    // For checkstatus if end_date is final
    public function getComputedStatusAttribute()
    {
        $status = $this->status;

        if ($status !== 'paid' && now()->gt($this->end_date)) {
            $status = 'expired';
        }

        return $status;
    }

    public function getIsPaidAttribute()
    {
        return $this->status === 'paid';
    }

    public function getIsInstallmentAttribute()
    {
        return $this->status === 'installment';
    }


    // Relations
    public function manualPayments()
    {
        return $this->hasMany(ManualPayment::class, 'bill_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function user()
    {
        return $this->student->user;
    }
}
