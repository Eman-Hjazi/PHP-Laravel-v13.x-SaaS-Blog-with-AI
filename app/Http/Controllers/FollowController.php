<?php

namespace App\Http\Controllers;

use App\Jobs\SendNotification;
use App\Mail\GreetingMessage;
use App\Models\User;
use App\Notifications\FollowNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class FollowController extends Controller
{
    public function store(string $id)
    {
        $userToFollow = User::findOrFail($id);
        $currentUser = auth()->user();

        // التحقق مما إذا كان السجل موجوداً مسبقاً (Guard Clause)
        $isAlreadyFollowing = $currentUser->following()
            ->where('user_id', $userToFollow->id)
            ->exists(); // ترجع true أو false دون جلب البيانات [1]

        // التحقق من عدم متابعة النفس ومن عدم وجود متابعة سابقة
        if (!$isAlreadyFollowing && $currentUser->id !== $userToFollow->id) {
            $currentUser->following()->attach($userToFollow->id, [
                'id' => Str::uuid(),
                'created_at' => now(),
            ]);

            // إرسال الإشعار فقط في حال المتابعة الجديدة
            // $userToFollow->notify(new FollowNotification($currentUser, $userToFollow));
            dispatch(new SendNotification(new FollowNotification($currentUser, $userToFollow), $userToFollow));
            // Notification::send($userToFollow,new FollowNotification($currentUser,$userToFollow));
            // Notification::route('mail','test@gmail.com')
            // ->notify(new FollowNotification($currentUser,$userToFollow));
            // Mail::to([$userToFollow->email])->send(new GreetingMessage($userToFollow->name));
        }
        return Redirect::back();
    }

    public function destroy(Request $request, string $id)
    {
        auth()->user()->following()->detach($id);
        return Redirect::back();
    }
}
