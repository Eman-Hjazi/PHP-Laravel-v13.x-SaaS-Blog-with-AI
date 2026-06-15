<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['title', 'content', 'user_id', 'slug', 'status', 'cover_image'])]
class Post extends Model
{

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class)->withDefault([
            'name' => 'Uncategorized',
        ]);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    protected function content(): Attribute
    {
        return Attribute::make(
            set: fn($value) => strip_tags($value, '<h2><h3><h4><h5><h6><p><b><i><ul><ol><li><a><img><br><hr>'),
        );
    }

    protected function title(): Attribute
    {
        return Attribute::make(

            get: fn($value) => ucwords($value),
            set: fn($value) => strip_tags($value),
        );
    }

    protected function thumbnailUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                // التحقق من وجود مسار الصورة في قاعدة البيانات
            return $this->cover_image
            ?
            Storage::disk('public')->url($this->cover_image)
            : asset('images/default-thumbnail.jpg');
            }
        );
    }
}
