<?php

namespace App\Services;

use App\Actions\FileUpload;
use App\Actions\SyncPostTags;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PostService
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected FileUpload $fileUpload, protected SyncPostTags $syncPostTags)
    {
        //
    }

    public function create(PostRequest $request): Post
    {
        $clean = $request->validated();
        $data = array_merge($clean, [
            'status' => 'published',
            'cover_image' => $this->fileUpload->handle('cover', 'covers'),
        ]);
        DB::beginTransaction();
        try {

            $post = Post::create($data);
            //create tags and associated with post
            $this->syncPostTags->handle($post, $clean['tags'] ?? '');
            DB::commit();
            return $post;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(PostRequest $request, Post $post)
    {
        // 1. جلب البيانات التي تم التحقق منها
        $clean = $request->validated();

        // 2. الاحتفاظ بمسار الصورة القديمة قبل التحديث لحذفها لاحقاً
        $oldCoverImage = $post->getOriginal('cover_image');

        // 3. رفع الصورة الجديدة إذا أُرسلت، أو الاحتفاظ بالقديمة
        // ملاحظة: مررنا الحقل 'cover' مباشرة للدالة وهي ستتحقق داخلياً بـ hasFile
        $coverImage = $this->fileUpload->handle('cover', 'covers') ?? $post->cover_image;

        // 4. دمج الصورة مع البيانات المجهزة للحفظ
        $data = array_merge($clean, [
            'cover_image' => $coverImage,
        ]);

        try {
            DB::transaction(function () use ($post, $data, $clean) {
                // تحديث بيانات المقال
                $post->update($data);

                // تحديث الوسوم (التاغات)
                $this->syncPostTags->handle($post, $clean['tags'] ?? []);
            });

            // 5. حذف الصورة القديمة من السيرفر فقط إذا تم رفع صورة جديدة بنجاح
            if ($oldCoverImage && $oldCoverImage !== $post->cover_image) {
                Storage::disk('public')->delete($oldCoverImage);
            }

            return $post;
        } catch (\Throwable $e) {
            throw $e;
        }
    }
}
