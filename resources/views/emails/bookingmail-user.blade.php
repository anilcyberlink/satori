<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
</head>
<body style="margin:0; padding:20px 10px; background-color:#f4f5f7; font-family:Arial, Helvetica, sans-serif; color:#333;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:700px; margin:0 auto; background:#ffffff; border:1px solid #e5e7eb;">
        <!-- HEADER -->
        <tr>
            <td style="padding:25px 30px; text-align:center; border-bottom:1px solid #eeeeee;">
                <img src="{{ asset('theme-assets/img/logo/logo.webp') }}" alt="{{ $setting->site_name ?? 'Satori Adventures' }}" style="width:150px; max-width:100%; height:auto;">
            </td>
        </tr>
        <!-- INTRODUCTION -->
        <tr>
            <td style="padding:30px;">
                <h2 style="margin:0 0 15px; font-size:23px; color:#222;">Thank You for Your Booking Request!</h2>
                <p style="margin:0 0 12px; font-size:14px; line-height:24px; color:#555;">
                    Dear {{ $data->full_name }},
                </p>
                <p style="margin:0; font-size:14px; line-height:24px; color:#555;">
                    Thank you for choosing {{ $setting->site_name ?? 'Satori Adventures' }}. We have successfully received your trip booking request. Our team will review your details and get in touch with you shortly.
                </p>
                <p style="margin:15px 0 0; font-size:13px; color:#777;">
                    <strong>Submitted On:</strong> {{ $data->created_at ? $data->created_at->format('d M Y, h:i A') : '-' }}
                </p>
            </td>
        </tr>
        <!-- BOOKING SUMMARY -->
        <tr>
            <td style="padding:0 30px 10px;">
                <h3 style="margin:0; padding-bottom:10px; font-size:17px; color:#222; border-bottom:1px solid #e5e7eb;">Your Booking Summary</h3>
            </td>
        </tr>
        <tr>
            <td style="padding:5px 30px 20px;">
                <table width="100%" cellpadding="9" cellspacing="0" style="border-collapse:collapse; font-size:13px;">
                    <tr><td width="40%" style="border-bottom:1px solid #eee; color:#666;">Trip Name</td><td style="border-bottom:1px solid #eee; font-weight:bold;">{{ $data->trip_title ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Arrival Date</td><td style="border-bottom:1px solid #eee;">{{ $data->arrival_date ? \Carbon\Carbon::parse($data->arrival_date)->format('d M Y') : '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Departure Date</td><td style="border-bottom:1px solid #eee;">{{ $data->departure_date ? \Carbon\Carbon::parse($data->departure_date)->format('d M Y') : '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Total Travellers</td><td style="border-bottom:1px solid #eee;">{{ $data->total_travellers ?? '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Adults</td><td style="border-bottom:1px solid #eee;">{{ $data->adult_pax ?? '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Children</td><td style="border-bottom:1px solid #eee;">{{ $data->children_pax ?? '-' }}</td></tr>
                </table>
            </td>
        </tr>
        <!-- CUSTOMER DETAILS -->
        <tr>
            <td style="padding:10px 30px 5px;">
                <h3 style="margin:0; padding-bottom:10px; font-size:17px; color:#222; border-bottom:1px solid #e5e7eb;">Your Contact Details</h3>
            </td>
        </tr>
        <tr>
            <td style="padding:5px 30px 20px;">
                <table width="100%" cellpadding="9" cellspacing="0" style="border-collapse:collapse; font-size:13px;">
                    <tr><td width="40%" style="border-bottom:1px solid #eee; color:#666;">Full Name</td><td style="border-bottom:1px solid #eee;">{{ $data->full_name ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Email</td><td style="border-bottom:1px solid #eee;">{{ $data->email ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Phone</td><td style="border-bottom:1px solid #eee;">{{ $data->phone ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Country</td><td style="border-bottom:1px solid #eee;">{{ $data->country ?: '-' }}</td></tr>
                </table>
            </td>
        </tr>
        <!-- NEXT STEPS -->
        <tr>
            <td style="padding:10px 30px 25px;">
                <div style="padding:18px; background:#f8f8f8; border-left:3px solid #14a6a0;">
                    <h3 style="margin:0 0 8px; font-size:15px; color:#222;">What's Next?</h3>
                    <p style="margin:0; font-size:13px; line-height:22px; color:#555;">
                        Our team will review your booking request and contact you using your preferred contact method to discuss availability, payment details, and the next steps.
                    </p>
                </div>
                <p style="margin:20px 0 0; font-size:13px; line-height:22px; color:#555;">
                    If you have any questions or need to update your booking information, please contact our team.
                </p>
                <p style="margin:15px 0 0; font-size:14px; color:#333;">
                    Best Regards,<br>
                    <strong>{{ $setting->site_name ?? 'Satori Adventures' }} Team</strong>
                </p>
            </td>
        </tr>
        <!-- FOOTER -->
        <tr>
            <td style="padding:20px 30px; text-align:center; background:#f8f8f8; border-top:1px solid #eeeeee;">
                <p style="margin:0 0 5px; font-size:13px; color:#555;">{{ $setting->site_name ?? 'Satori Adventures' }}</p>
                <p style="margin:0; font-size:12px; line-height:20px; color:#777;">Email: {{ $setting->email_primary ?? '-' }}</p>
            </td>
        </tr>
    </table>
</body>
</html>