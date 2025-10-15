<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BankAccount extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'bank_name',
        'account_number',
        'account_name',
        'status',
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

    protected $appends = [
        'status_label',
        'status_color',
        'status_badge',
    ];

    // ATTRIBUTE

    // Status label & color and others attribute
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'active' => 'Aktif',
            'inactive' => 'Non Aktif',
            default    => ucfirst($this->status),
        };
    }

    // Warna Status (Bootstrap/ Tailwind class)
    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'inactive' => 'red',
            'active' => 'green',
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
}
