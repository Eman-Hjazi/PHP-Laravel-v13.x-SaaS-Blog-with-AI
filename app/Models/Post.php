<?php

namespace App\Models;

use App\Enums\PostStatus;
use App\Http\Resources\PostResource;
use App\Models\Scopes\OwnerScope;
use App\Observers\PostObserver;
use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Attributes\UseResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['title', 'content', 'status', 'cover_image', 'published_at', 'meta'])]

#[ScopedBy(OwnerScope::class)]
#[ObservedBy(PostObserver::class)]
#[Hidden(['status','deleted_at'])]
#[Appends(['publish_time','thumbnail_url','read_time'])]
#[UseResource(PostResource::class)]
class Post extends Model
{
    use SoftDeletes;
    use Prunable;
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'status' => PostStatus::class,
            'meta' => 'json',
        ];
    }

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

    //way 2
    protected static function booted(): void
    {
        // static::addGlobalScope('owner',new OwnerScope);
        // static::creating(function (Post $post) {
        //     $post->slug = Str::slug($post->title);
        //     $post->user_id = Auth::id();
        // });

        // static::forceDeleted(function (Post $post) {
        //     if ($post->cover_image) {
        //         Storage::disk('public')->delete($post->cover_image);
        //     }
        // });
        // static::observe(PostObserver::class);
    }


    public function scopePublished(Builder $builder, $time = null): Builder
    {

        return $builder->withoutGlobalScope('owner')
            ->where('status', PostStatus::PUBLISHED)
            ->where(function ($q) use ($time) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', $time ?? now());
            });
    }

    public function scopeStatus(Builder $builder, PostStatus $status): Builder
    {
        return $builder->where('status', $status);
    }

    public function scopeSlug(Builder $builder, String $slug): Builder
    {
        return $builder->where('slug', $slug);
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

    public function publishTime(): Attribute
    {
        return new Attribute(
            get: fn() => $this->published_at ?? $this->created_at
        );
    }

    public function readTime(): Attribute
    {
        return (new Attribute(
            get: fn() => ceil(str_word_count(strip_tags($this->content)) / 200)
        ))->shouldCache();
    }
}
