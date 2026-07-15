<?php

namespace App\Mail;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PostSummaryMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * @var \Illuminate\Database\Eloquent\Collection
     */


    /**
     * ✅ لاحظ: نفّذنا ShouldQueue هنا أيضاً!
     * يعني كل إيميل رح يروح للكيو
     */
    public function __construct(protected Post $posts)
    {
        $this->onQueue('emails');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'ملخص المنشورات الأسبوعية',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mails.posts-summary',
            with: [
                'posts' => $this->posts,
            ],
        );
    }
}
