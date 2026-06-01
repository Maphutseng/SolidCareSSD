<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Urgent SolidCare chat safety alert</title>
    </head>
    <body style="margin:0; padding:24px; background:#f8fafc; font-family:Arial, Helvetica, sans-serif; color:#1f2937;">
        <div style="max-width:640px; margin:0 auto; background:#ffffff; border:1px solid #e5e7eb; border-radius:8px; overflow:hidden;">
            <div style="padding:24px 28px; background:#991b1b; color:#ffffff;">
                <h1 style="margin:0; font-size:24px;">Urgent Chat Safety Alert</h1>
            </div>

            <div style="padding:28px;">
                <p style="margin-top:0;">A student chat message was flagged for possible immediate danger and needs counsellor review.</p>

                <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:8px; padding:18px 20px; margin:20px 0;">
                    <p style="margin:0 0 10px;"><strong>Student:</strong> {{ $student->name ?: 'Unknown student' }}</p>
                    <p style="margin:0 0 10px;"><strong>Student ID:</strong> {{ $student->student_id ?: $student->id_number ?: '-' }}</p>
                    <p style="margin:0 0 10px;"><strong>Email:</strong> {{ $student->email ?: '-' }}</p>
                    <p style="margin:0 0 10px;"><strong>Detected:</strong> {{ $message->created_at ? $message->created_at->format('d-m-Y h:i A') : now()->format('d-m-Y h:i A') }}</p>
                    <p style="margin:0;"><strong>Message:</strong> {{ $message->content }}</p>
                </div>

                <p>Please review the counselling dashboard and follow your campus emergency response process immediately.</p>

                <p style="margin-bottom:0;">SolidCare SSD</p>
            </div>
        </div>
    </body>
</html>
