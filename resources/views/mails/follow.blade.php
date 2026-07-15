<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>New Follower Alert</title>
</head>

<body
    style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px;">
    <div
        style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 30px; border-radius: 8px; border: 1px solid #e1e1e1;">

        {{-- الترحيب بالمستلم --}}
        <h2 style="color: #2d3748; margin-top: 0;">Hi {{ $notifiableName }},</h2>

        <p style="font-size: 16px; color: #4a5568; line-height: 1.6;">
            Great news! <strong>{{ $followerName }}</strong> (@{{ $followerHandle }}) is now following you on
            <strong>Write.ai</strong>.
        </p>

        {{-- زر الانتقال للملف الشخصي مع تنسيق يدوي --}}
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ $profileUrl }}"
                style="background-color: #4a5568; color: #ffffff; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">
                View Profile
            </a>
        </div>

        <p style="font-size: 14px; color: #718096; border-top: 1px solid #edf2f7; padding-top: 20px;">
            Thank you for being part of our community!<br>
            Best regards, <br>
            <strong>Write.ai Team</strong>
        </p>
    </div>
</body>

</html>
