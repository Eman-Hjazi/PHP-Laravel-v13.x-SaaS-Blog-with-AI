<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class NotificationController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // جلب الإشعارات مرتبة من الأحدث للأقدم مع Pagination لضمان الأداء
        $notifications = $user->notifications()
            ->latest() // ترتيب تنازلي حسب وقت الإنشاء
            ->paginate(10); // عرض 10 إشعارات فقط لكل صفحة

        return view('dashboard.notifications', compact('notifications'));
    }

    /**
     * تحويل الإشعار إلى حالة "مقروء" [645، 646]
     */
    public function read(string $id)
    {
        // حماية IDOR: البحث فقط ضمن إشعارات المستخدم الحالي
        $notification = auth()->user()->unreadNotifications()->findOrFail($id);

        // ميثود مدمجة لتحديث حقل read_at تلقائياً
        $notification->markAsRead();

        return redirect()->route('dashboard.notifications.index'); // العودة للصفحة السابقة
    }

    /**
     * تحويل الإشعار إلى حالة "غير مقروء" [648، 649]
     */
    public function unread(string $id)
    {
        $notification = auth()->user()->readNotifications()->findOrFail($id);

        // إعادة الحالة لـ null لكي يظهر الإشعار كجديد
        $notification->markAsUnread();

        return redirect()->route('dashboard.notifications.index');
    }

    public function destroy(string $id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->delete();
    }
}
