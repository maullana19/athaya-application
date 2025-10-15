<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'title',
        'slug',
        'content',
        'published_at',
        'thumbnail',
        'category_post',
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
        'category_post_name',
        'short_content'
    ];


    /* -------------------------------- ATTRIBUTE ------------------------------- */

    // Get Category Post Name
    public function getCategoryPostNameAttribute()
    {
        return optional($this->category_posting)->name;
    }

    // Short Content
    public function getShortContentAttribute()
    {

        return Str::limit($this->content, 50);
    }

    /* ------------------------------ RELATIONSHIP ------------------------------ */
    public function category_posting()
    {
        return $this->belongsTo(PostCategory::class, 'category_post');
    }
}
