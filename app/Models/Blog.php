<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Blog extends Model
{
    use SoftDeletes;
    use HasFactory;
        protected $fillable = [
        'title',
        'description',
        'image',
        'published_at',
        'category',
        'featured',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'status'
    ];
    public function translations(): HasMany
    {
        return $this->hasMany(BlogTranslation::class);
    }
}
