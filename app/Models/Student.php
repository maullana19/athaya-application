<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Student extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';


    protected $fillable = [
        'name_student',
        'code_student',
        'nisn',
        'place_of_birth',
        'date_of_birth',
        'gender',
        'religion',
        'address',
        'hobbies',
        'aspiration',
        'images_src',
        'status',
        'user_id',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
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


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }


    // Generate Code For Student
    public static function generateCode()
    {
        $prefix = 'PAT';
        $year = date('Y');

        // Ambil ID terakhir untuk increment
        $lastStudent = self::orderBy('id', 'desc')->first();
        $number = $lastStudent ? ((int) explode('-', $lastStudent->code_student)[1] + 1) : 1;

        return sprintf('%s-%03d-%s', $prefix, $number, $year);
    }
}
