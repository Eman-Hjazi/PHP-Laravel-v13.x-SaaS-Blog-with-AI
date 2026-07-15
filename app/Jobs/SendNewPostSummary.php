<?php

namespace App\Jobs;

use App\Mail\PostSummaryMail;
use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendNewPostSummary implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // ══════════════════════════════════════════
        // الخطوة 1: جلب البوستات التي نُشرت هذا الأسبوع
        // ══════════════════════════════════════════
        $posts = Post::where('created_at', '>=', now()->startOfWeek())
            ->where('created_at', '<=', now()->endOfWeek())
            ->orderBy('created_at', 'desc')
            ->get();

        // لو ما في بوستات → لا داعي لإرسال إيميل
        if ($posts->isEmpty()) {
            return;
        }

        // ══════════════════════════════════════════
        // الخطوة 2: إنشاء Mailable Object
        // ══════════════════════════════════════════
        $mailable = new PostSummaryMail($posts);

        // ══════════════════════════════════════════
        // الخطوة 3: جلب المستخدمين وإرسال الإيميل
        // ══════════════════════════════════════════

        // ✅ الطريقة الصحيحة مع cursor() - شرح مفصل في الجزء التالي
        User::cursor()->each(function ($user) use ($mailable) {
            Mail::to($user->email)->send($mailable);
        });
    }
}
