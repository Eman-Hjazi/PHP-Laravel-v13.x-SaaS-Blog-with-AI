<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,

            // شرط مبني على قيمة: لن يظهر مفتاح 'published_at' إطلاقاً في الجيسون إذا كانت قيمته نل!
            'published_at' => $this->when($this->published_at, $this->published_at),

            // شرط الحماية من الـ N+1 (مهم جداً):
            // لن يتم جلب أو إرجاع علاقة التصنيف والمؤلف إلا إذا قمنا بعمل Eager Loading (With) لهما في الكنترولر
            'category' => $this->whenLoaded('category', function () {
                return new CategoryResource($this->category); // تمرير العلاقة لريسورس خاص بها
            }),

            'author' => $this->whenLoaded('user', function () {
                return new UserResource($this->user);
            }),
        ];
    }
}
