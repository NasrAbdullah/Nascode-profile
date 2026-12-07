
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رسالة جديدة - Nascode</title>
</head>
<body style="margin:0;padding:30px 15px;background:#f3f4f6;font-family:Arial,sans-serif;color:#172033;">

    <div style="max-width:650px;margin:auto;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">

        <div style="background:#0b1424;padding:25px 30px;text-align:center;">
            <h1 style="margin:0;color:#ffffff;font-size:25px;">
                Nascode
            </h1>
            <p style="margin:10px 0 0;color:#cbd5e1;font-size:14px;">
                رسالة تواصل جديدة من الموقع
            </p>
        </div>

        <div style="padding:30px;">

            <h2 style="margin:0 0 25px;font-size:20px;">
                تفاصيل الرسالة
            </h2>

            <div style="margin-bottom:18px;">
                <strong>اسم المرسل:</strong>
                <p dir="auto" style="margin:7px 0;color:#475569;">
                    {{ $contactMessage->name }}
                </p>
            </div>

            <div style="margin-bottom:18px;">
                <strong>البريد الإلكتروني:</strong>
                <p dir="auto" style="margin:7px 0;color:#2563eb;">
                    {{ $contactMessage->email }}
                </p>
            </div>

            <div style="margin-bottom:18px;">
                <strong>الموضوع:</strong>
                <p dir="auto" style="margin:7px 0;color:#475569;">
                    {{ $contactMessage->subject }}
                </p>
            </div>

            <div style="margin-top:25px;">
                <strong>محتوى الرسالة:</strong>

                <div dir="auto" style="margin-top:10px;padding:18px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;line-height:1.9;white-space:pre-wrap;overflow-wrap:anywhere;">{{ $contactMessage->message }}</div>
            </div>

            <p style="margin:25px 0 0;color:#94a3b8;font-size:12px;">
                تاريخ الاستلام:
                {{ $contactMessage->created_at?->format('Y-m-d H:i') }}
            </p>

        </div>

        <div style="padding:18px;background:#f8fafc;text-align:center;color:#64748b;font-size:12px;">
            هذه رسالة تلقائية من نظام التواصل في Nascode.
        </div>

    </div>

</body>
</html>
