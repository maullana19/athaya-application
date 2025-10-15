<?php

namespace App\Models;

use App\HasFormattedDates;
use App\HasFormattedRupiah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFormattedDates, HasFormattedRupiah;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name_service',
        'price',
        'is_active',
        'categories_id',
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
        'category_name',
        'rupiah_formatted',
        'created_at_formatted',
        'status_label',
        'status_color',
        'status_badge',
    ];

    /* ------------------------------ RELATIONSHIP ------------------------------ */
    public function category()
    {
        return $this->belongsTo(Category::class, 'categories_id');
    }

    public function bills()
    {
        return $this->belongsToMany(Bill::class, 'bill_service')
            ->withPivot('price')
            ->withTimestamps();
    }

    /* -------------------------------- Attribute ------------------------------- */
    public function getCategoryNameAttribute()
    {
        return $this->category ? $this->category->name_category : '-';
    }

    public function getCreatedAtFormattedAttribute()
    {
        return $this->formatDate($this->created_at, 'd-m-Y');
    }

    public function getRupiahFormattedAttribute()
    {
        return $this->formatRupiah($this->price);
    }

    // Status label & color and others attribute
    public function getStatusLabelAttribute()
    {
        return match ($this->is_active) {
            'active' => 'Aktif',
            'inactive' => 'Non Aktif',
            default    => ucfirst($this->is_active),
        };
    }

    // Warna Status (Bootstrap/ Tailwind class)
    public function getStatusColorAttribute()
    {
        return match ($this->is_active) {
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
