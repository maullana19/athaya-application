<?php

namespace App\Models;

use App\HasFormattedDates;
use App\HasFormattedRupiah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ManualPayment extends Model
{
    use HasFactory, HasFormattedDates, HasFormattedRupiah;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'amount',
        'transfer_date',
        'proof',
        'status',
        'bill_id',
        'verified_by',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    protected $casts = [
        'transfer_date' => 'date',
    ];

    /* --------------------------------- Appends -------------------------------- */
    protected $appends = [
        'transfer_date_formatted',
        'amount_formatted',
        'short_id',
        'verified_by_name',
        'is_pending',
        'student_names',
        'parent_names',
        'status_label',
        'status_color',
        'status_badge',
        'admin_fee',
        'total_payment',
    ];

    /* --------------------------------- Scopes --------------------------------- */

    public function scopeVerified($query)
    {
        return $query->where('status', 'verified');
    }


    /* -------------------------------- Attribute -------------------------------- */

    // Get 6 last ID Payment
    public function getShortIdAttribute()
    {
        $lastPart = substr(strrchr($this->id, '-'), 1);
        return 'PPA-' . strtoupper($lastPart);
    }

    // Format Date
    public function getTransferDateFormattedAttribute()
    {
        return $this->formatDate($this->transfer_date, 'd-m-Y');
    }

    // Format Number
    public function getAmountFormattedAttribute()
    {
        return $this->formatRupiah($this->amount);
    }

    // Get verified by
    public function getVerifiedByNameAttribute()
    {
        return $this->verifiedBy?->name ?? 'Belum diverifikasi';
    }

    // Status Label
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'verified' => 'Diterima',
            'rejected' => 'Ditolak',
            'pending'  => 'Menunggu',
            default    => ucfirst($this->status),
        };
    }

    // Color Status
    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'verified' => 'green',
            'rejected' => 'gray',
            'pending'  => 'red',
            default    => 'black',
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

    // Nama siswa
    public function getStudentNamesAttribute()
    {
        return $this->bill?->student?->name_student ?? '-';
    }

    // Nama orang tua (user)
    public function getParentNamesAttribute()
    {
        return $this->bill?->student?->user?->name ?? '-';
    }

    // Get Status PENDING
    public function getIsPendingAttribute()
    {
        return $this->status === 'pending';
    }

    // Fee Admin
    public function getAdminFeeAttribute()
    {
        return 2000; // bisa ubah sesuai kebijakan
    }

    // Fee admin + amount payment
    public function getTotalPaymentAttribute()
    {
        return $this->amount + $this->admin_fee;
    }



    /* ------------------------------ Relationship ------------------------------ */
    public function bill()
    {
        return $this->belongsTo(Bill::class, 'bill_id');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
