<x-mail::message>
    <div style="max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px;">
        <h1 style="color: #333;">📰 ملخص المنشورات الأسبوعية</h1>
        <p style="color: #666;">مرحباً، إليك أحدث المنشورات على منصتنا هذا الأسبوع:</p>

        @foreach($posts as $post)
        <div style="border: 1px solid #eee; padding: 15px; margin: 10px 0; border-radius: 8px;">
            <h3 style="margin: 0 0 10px 0; color: #2c3e50;">{{ $post->title }}</h3>
            <p style="color: #555; margin: 0 0 10px 0;">{{ Str::limit($post->body, 100) }}</p>
            <a href="{{ url('/posts/' . $post->id) }}" style="color: #3498db; text-decoration: none;">
                اقرأ المزيد →
            </a>
        </div>
        @endforeach

        <hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;">
        <p style="color: #999; font-size: 12px; text-align: center;">
            تم إرسال هذه الرسالة تلقائياً من منصتنا.
        </p>
    </div>
</x-mail::message>
