<?php

namespace App\Models;

use Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Support\Str;

class ActivityLog extends Model
{
    use Prunable;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'action',
        'description',
        'ip_address',
        'user_id',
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

    /* --------------------------------- APPENDS -------------------------------- */
    protected $appends = [
        'username',

    ];

    /* -------------------------------- ATTRIBUTE ------------------------------- */
    public function getUsernameAttribute()
    {
        return $this->user->name;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
