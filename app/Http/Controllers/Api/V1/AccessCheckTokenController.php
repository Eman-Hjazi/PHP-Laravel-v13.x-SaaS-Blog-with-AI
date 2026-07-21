<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;

class AccessCheckTokenController extends Controller
{
    public function store(Request $request)
    {
        // 1. عمل الـ Validation
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. البحث عن المستخدم بواسطة الإيميل (لا نضع الباسورد في الـ Where لأنه مشفر بالداتابيز)
        $user = User::where('email', $request->email)->first();

        // 3. التحقق من وجود المستخدم وصحة كلمة المرور بأسلوب الـ Guard Clauses
        if (!$user || !Hash::check($request->password, $user->password)) {
            return Response::json([
                'status' => false,
                'message' => 'Invalid email or password'
            ], 401); // 401 Unauthorized
        }

        // 4. تحديد اسم الجهاز المستدعي من الـ Request أو عبر الـ User-Agent
        $deviceName = $request->post('device', $request->userAgent());

        // 5. تحديد الصلاحيات (اختياري) وتاريخ الانتهاء (مثلاً بعد 30 يوماً)
        $abilities = ['*']; // كل الصلاحيات كأفضل ممارسة للتطبيقات الخاصة
        $expiresAt = now()->addDays(30);

        // 6. توليد التوكن برمجياً
        $tokenResult = $user->createToken($deviceName, $abilities, $expiresAt);

        // 7. إرجاع النتيجة الاحترافية للمطور (201 Created لأننا أنشأنا التوكن)
        return Response::json([
            'token' => $tokenResult->plainTextToken, // التوكن النصي النقي للفرونت آند
            'user' => $user->append(['avatar_url']),
        ], 201);
    }

    public function destroy(Request $request, $id = null)
    {
        $user = $request->user('sanctum'); // جلب اليوزر من جارد سانكتوم بأمان

        // الحالة الأولى: إذا طلب العميل كلمة 'all'، نحذف كل التوكنز بجميع الأجهزة
        if ($id === 'all') {
            $user->tokens()->delete(); // استخدام العلاقة لحذف الكل
            return response()->json(null, 204); // 204 No Content للأفعال التي تحذف بنجاح
        }

        // الحالة الثانية: إذا تم تمرير ID لتوكن معين، نقوم بحذفه بعد التحقق من الملكية
        if ($id !== null) {
            // جلب كلاس الموديل الديناميكي من مكتبة سانكتوم كأفضل ممارسة بحثية
            $tokenModel = sanctum()->personalAccessTokenModel();
            $token = $tokenModel::find($id);

            // تأمين حماية الملكية (برمجية حذرة): نتحقق أن التوكن يخص هذا اليوزر وليس لغيره
            if ($token && $token->tokenable_id === $user->id && $token->tokenable_type === get_class($user)) {
                $token->delete();
                return response()->json(null, 204);
            }

            return response()->json(['message' => 'Token not found or forbidden'], 403); // 403 Forbidden
        }

        // الحالة الثالثة الافتراضية: حذف التوكن الحالي الذي أرسل اليركويست الآن فقط
        $user->currentAccessToken()->delete();
        return response()->json(null, 204);
    }
}
