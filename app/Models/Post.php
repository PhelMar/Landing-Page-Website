<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

use function PHPUnit\Framework\isString;

class Post extends Model
{
    protected $table = 'posts';
    protected $fillable = [
        'post_title',
        'post_desc',
        'published_at',
        'category_post_id',
        'post_img'
    ];

    protected function casts(): array
    {
        return [
            'post_img' => 'array'
        ];
    }

    public function category_post(): BelongsTo
    {
        return $this->belongsTo(CategoryPost::class);
    }

    public static function booted()
    {
        static::deleting(function ($post) {
            foreach ($post->post_img ?? [] as $filename) {
                Storage::disk('public')->delete('post_folder/' . $filename);
            }
        });
    }

    public function setPostImgAttribute($value)
    {
        $oldImages = $this->post_img ?? [];

        $this->attributes['post_img'] = json_encode($value);

        $newFilenames = collect($value)->map(fn($file) => isString($file) ? $file : basename($file))->toArray();

        $filesToDelete = array_diff($oldImages, $newFilenames);

        foreach ($filesToDelete as $filename) {
            Storage::disk('public')->delete('post_folder/' . $filename);
        }
    }
}
