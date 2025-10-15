<?php

namespace App\Models;

use App\HasFormattedDates;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Student extends Model
{
    use HasFactory, HasFormattedDates;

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

    protected $appends = [
        'date_of_birth_formatted',
        'created_at_formatted',
        'updated_at_formatted',
        'user_name',
        'status_label',
    ];

    protected $casts = [
        'date_of_birth' => 'date:Y-m-d',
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


    // RELATIONSHIP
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

    // Formated Date
    public function getDateOfBirthFormattedAttribute()
    {
        return $this->formatDate($this->date_of_birth, 'd-m-Y');
    }

    public function getCreatedAtFormattedAttribute()
    {
        return $this->formatDate($this->date_of_birth, 'd-m-Y');
    }

    public function getUpdatedAtFormattedAttribute()
    {
        return $this->formatDate($this->date_of_birth, 'd-m-Y');
    }

    // Get Other Data
    public function getUserNameAttribute()
    {
        return $this->user ? $this->user->name : '-';
    }

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'active' => 'Aktif',
            'inactive' => 'Non Aktif',
            default    => ucfirst($this->status),
        };
    }
}
