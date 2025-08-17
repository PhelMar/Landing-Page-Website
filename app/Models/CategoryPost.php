<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoryPost extends Model
{
    protected $table = 'category_posts';
    protected $fillable = [
        'category_post_name'
    ];

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
}
