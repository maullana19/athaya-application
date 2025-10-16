<?php

namespace App\Models;

use App\HasFormattedDates;
use App\HasFormattedRupiah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Bill extends Model
{
    use HasFormattedDates, HasFormattedRupiah;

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
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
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

    /* --------------------------------- Appends -------------------------------- */
    protected $appends = [
        'short_bill_id',
        'student_name',
        'amount_formatted',
        'remaining_formatted',
        'paid_formatted',
        'start_date_formatted',
        'end_date_formatted',
        'amount',
        'status_label',
        'status_color',
        'status_badge',
    ];

    /* -------------------------------- Attribute ------------------------------- */
    // Get 6 last ID BILL
    public function getShortBillIdAttribute()
    {
        $lastPart = substr(strrchr($this->id, '-'), 1);
        return 'BPA-' . strtoupper($lastPart);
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

    public function getStudentNameAttribute()
    {
        return $this->student ? $this->student->name_student : null;
    }

    public function getUserAttribute()
    {
        return $this->student ? $this->student->user : null;
    }

    public function getStartDateFormattedAttribute()
    {
        return $this->formatDate($this->start_date, 'd-m-Y');
    }

    public function getEndDateFormattedAttribute()
    {
        return $this->formatDate($this->end_date, 'd-m-Y');
    }

    public function getAmountFormattedAttribute()
    {
        return $this->formatRupiah($this->amount);
    }

    public function getRemainingFormattedAttribute()
    {
        return $this->formatRupiah($this->remaining_amount);
    }

    public function getPaidFormattedAttribute()
    {
        return $this->formatRupiah($this->paid_amount);
    }

    public function getAmountAttribute()
    {
        return $this->services->sum('pivot.price');
    }

    public function getTotalPriceAttribute()
    {
        return $this->services->sum('pivot.price');
    }

    // Status label & color and others attribute
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'unpaid' => 'Belum lunas',
            'paid' => 'Lunas',
            'installment'  => 'Menyicil',
            'expired' => 'Expired',
            default    => ucfirst($this->status),
        };
    }

    // Warna Status (Bootstrap/ Tailwind class)
    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'unpaid' => 'red',
            'paid' => 'green',
            'installment' => 'blue',
            'expired' => 'gray',
            default => 'blue',
        };
    }

    // Badge HTML langsung dari Model
    public function getStatusBadgeAttribute()
    {
        return '<span class="px-2 py-1 text-xs rounded-full text-nowrap bg-'
            . $this->status_color . '-500 text-white">'
            . $this->status_label .
            '</span>';
    }

    /* ----------------------------- OTHER FUNCTION ----------------------------- */
    // App\Models\Bill.php

    public function recalculatePaymentStatus()
    {
        $verifiedPayments = $this->manualPayments()->where('status', 'verified')->get();

        $this->paid_amount = $verifiedPayments->sum('amount');
        $this->remaining_amount = max(0, $this->amount - $this->paid_amount);

        if ($this->remaining_amount <= 0) {
            $this->status = 'paid';
        } elseif ($this->paid_amount > 0) {
            $this->status = 'installment';
        } else {
            $this->status = 'unpaid';
        }

        $this->save();
    }



    /* ------------------------------ Relationship ------------------------------ */
    public function manualPayments()
    {
        return $this->hasMany(ManualPayment::class, 'bill_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'bill_service')
            ->withPivot('price')
            ->withTimestamps();
    }


    public function user()
    {
        return $this->student->user;
    }
}
