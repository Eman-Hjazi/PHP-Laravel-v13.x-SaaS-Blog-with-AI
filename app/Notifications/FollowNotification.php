<?php

namespace App\Notifications;

use App\Mail\GreetingMessage;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FollowNotification extends Notification implements ShouldQueue
{
    use Queueable;

    // تأكدي أن الترتيب هنا يطابق الترتيب في الـ Controller
    public function __construct(protected User $user, protected User $follower)
    {
        $this->onQueue('notifications');
    }

    public function via(object $notifiable): array
    {
        // تصحيح: لا تكرري 'mail' مرتين. ابدئي بـ 'database' فقط [1].
        $channels = ['database', 'mail', 'broadcast'];

        // if ($notifiable->email_notify) {
        //     $channels[] = 'mail'; // تضاف هنا فقط إذا كان المستخدم يفضلها [1]
        // }

        // if ($notifiable->broadcast_notify) {
        //     $channels[] = 'broadcast';
        // }

        return $channels;
    }

    public function toDatabase($notifiable): array
    {
        return [
            'title' => 'New Follower',
            'body'  => "{$this->follower->name} followed you", // هنا الاسم صحيح
            'link'  => route('users.profile', $this->follower->username), // استخدام username للرابط [2]
            'meta'  => [
                'follower_id'     => $this->follower->id,
                'follower_avatar' => $this->follower->avatar_url,
            ],
        ];
    }

    public function toMail(object $notifiable): MailMessage|GreetingMessage
    {
        // return (new GreetingMessage($notifiable->name))
        // ->to($notifiable->email);
        return (new MailMessage)
            // ->view('mails.follow', [
            //     'notifiableName' => $notifiable->name,
            //     'followerName' => $this->follower->name,
            //     'followerHandle' => $this->follower->username,
            //     'profileUrl'     => route('users.profile', $this->follower->username),
            // ]);
            ->subject('New Follower Alert!')
            // تصحيح: إزالة المسافة الزائدة داخل الأقواس [3]
            // ->greeting("Hi {$notifiable->name},")
            // التأكد من استخدام اسم المتابع الحقيقي المحقون في الكلاس [4]
            ->line("Great news! (@{$this->user->name}) {$this->follower->name}  started following you.")
            // تصحيح: موديل User لا يحتوي عادة على user_id، بل id أو username [2]
            ->action('View Profile', route('users.profile', $this->follower->username))
            ->line('Thank you for using our application!')
            ->salutation('Best regards, Write.ai')
            ->from('follow@write-ai.test', 'Write.ai')
            ->level('info');
    }

    public function toBroadcast(object $notifiable): array|BroadcastMessage
    {
        // البيانات المُرسَلة كـ WebSocket payload
        return new BroadcastMessage([
            'title' => 'New Follower',
            'body'  => "{$this->user->name} followed you", // هنا الاسم صحيح
            'link'  => route('users.profile', $this->follower->username), // استخدام username للرابط [2]
            'meta'  => [
                'follower_id'     => $this->follower->id,
                'follower_avatar' => $this->follower->avatar_url,
            ],
        ]);
        // Laravel تلقائياً يضيف: notification_id + type (اسم الـ Class)
    }
}
