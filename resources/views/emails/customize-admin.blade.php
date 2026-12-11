<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Custom Trip Request</title>
</head>
<body style="margin:0; padding:20px 10px; background-color:#f4f5f7; font-family:Arial, Helvetica, sans-serif; color:#333;">

    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:700px; margin:0 auto; background:#ffffff; border:1px solid #e5e7eb;">
        <tr>
            <td style="padding:25px 30px; text-align:center; border-bottom:1px solid #eeeeee;">
                <img src="{{ asset('theme-assets/img/logo/logo.webp') }}" alt="{{ $setting->site_name ?? 'Satori' }}" style="width:150px; max-width:100%; height:auto;">
            </td>
        </tr>

        <tr>
            <td style="padding:25px 30px 10px;">
                <h2 style="margin:0 0 10px; font-size:22px; color:#222;">New Custom Trip Request</h2>
                <p style="margin:0; font-size:14px; line-height:22px; color:#666;">
                    A new customized trip inquiry has been submitted through your website.
                </p>
                <p style="margin:12px 0 0; font-size:13px; color:#777;">
                    <strong>Submitted On:</strong>
                    {{ $customize->created_at ? $customize->created_at->format('d M Y, h:i A') : '-' }}
                </p>
            </td>
        </tr>

        {{-- Traveler Information --}}
        <tr>
            <td style="padding:15px 30px 5px;">
                <h3 style="margin:0; padding-bottom:10px; font-size:16px; color:#222; border-bottom:1px solid #e5e7eb;">
                    1. Traveler Information
                </h3>
            </td>
        </tr>
        <tr>
            <td style="padding:5px 30px 15px;">
                <table width="100%" cellpadding="9" cellspacing="0" style="border-collapse:collapse; font-size:13px;">
                    <tr><td width="40%" style="border-bottom:1px solid #eee; color:#666;">Full Name</td><td style="border-bottom:1px solid #eee;">{{ $customize->full_name ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Email Address</td><td style="border-bottom:1px solid #eee;">{{ $customize->email ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Phone / WhatsApp</td><td style="border-bottom:1px solid #eee;">{{ $customize->phone ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Country</td><td style="border-bottom:1px solid #eee;">{{ $customize->country ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">IP Address</td><td style="border-bottom:1px solid #eee;">{{ $customize->ip_address ?: '-' }}</td></tr>
                </table>
            </td>
        </tr>

        {{-- Destination and Trip Information --}}
        <tr>
            <td style="padding:15px 30px 5px;">
                <h3 style="margin:0; padding-bottom:10px; font-size:16px; color:#222; border-bottom:1px solid #e5e7eb;">
                    2. Destination & Trip Information
                </h3>
            </td>
        </tr>
        <tr>
            <td style="padding:5px 30px 15px;">
                <table width="100%" cellpadding="9" cellspacing="0" style="border-collapse:collapse; font-size:13px;">
                    <tr><td width="40%" style="border-bottom:1px solid #eee; color:#666;">Destination</td><td style="border-bottom:1px solid #eee;">{{ $customize->destination ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Other Destination</td><td style="border-bottom:1px solid #eee;">{{ $customize->destination_other ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Trip Types</td><td style="border-bottom:1px solid #eee;">{{ is_array($customize->trip_types) && count($customize->trip_types) ? implode(', ', $customize->trip_types) : '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Other Trip Type</td><td style="border-bottom:1px solid #eee;">{{ $customize->trip_type_other ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Specific Trip / Route / Place</td><td style="border-bottom:1px solid #eee;">{{ $customize->specific_place ?: '-' }}</td></tr>
                </table>
            </td>
        </tr>

        {{-- Travel Schedule --}}
        <tr>
            <td style="padding:15px 30px 5px;">
                <h3 style="margin:0; padding-bottom:10px; font-size:16px; color:#222; border-bottom:1px solid #e5e7eb;">
                    3. Travel Schedule
                </h3>
            </td>
        </tr>
        <tr>
            <td style="padding:5px 30px 15px;">
                <table width="100%" cellpadding="9" cellspacing="0" style="border-collapse:collapse; font-size:13px;">
                    <tr><td width="40%" style="border-bottom:1px solid #eee; color:#666;">Travel Timing Option</td><td style="border-bottom:1px solid #eee;">{{ $customize->time_option ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Preferred Travel Month</td><td style="border-bottom:1px solid #eee;">{{ $customize->travel_month ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Arrival Date</td><td style="border-bottom:1px solid #eee;">{{ $customize->arrival_date ? $customize->arrival_date->format('d M Y') : '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Departure Date</td><td style="border-bottom:1px solid #eee;">{{ $customize->departure_date ? $customize->departure_date->format('d M Y') : '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Flexible Duration</td><td style="border-bottom:1px solid #eee;">{{ $customize->flexible_duration ?: '-' }}</td></tr>
                </table>
            </td>
        </tr>

        {{-- Travelers --}}
        <tr>
            <td style="padding:15px 30px 5px;">
                <h3 style="margin:0; padding-bottom:10px; font-size:16px; color:#222; border-bottom:1px solid #e5e7eb;">
                    4. Travel Party & Travelers
                </h3>
            </td>
        </tr>
        <tr>
            <td style="padding:5px 30px 15px;">
                <table width="100%" cellpadding="9" cellspacing="0" style="border-collapse:collapse; font-size:13px;">
                    <tr><td width="40%" style="border-bottom:1px solid #eee; color:#666;">Traveling With</td><td style="border-bottom:1px solid #eee;">{{ $customize->travel_party ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Total Travelers</td><td style="border-bottom:1px solid #eee;">{{ $customize->traveler_count ?? '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Adults</td><td style="border-bottom:1px solid #eee;">{{ $customize->adults ?? '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Kids / Children</td><td style="border-bottom:1px solid #eee;">{{ $customize->kids ?? '-' }}</td></tr>
                </table>
            </td>
        </tr>

        {{-- Experience and Preferences --}}
        <tr>
            <td style="padding:15px 30px 5px;">
                <h3 style="margin:0; padding-bottom:10px; font-size:16px; color:#222; border-bottom:1px solid #e5e7eb;">
                    5. Experience & Travel Preferences
                </h3>
            </td>
        </tr>
        <tr>
            <td style="padding:5px 30px 15px;">
                <table width="100%" cellpadding="9" cellspacing="0" style="border-collapse:collapse; font-size:13px;">
                    <tr><td width="40%" style="border-bottom:1px solid #eee; color:#666;">Experience Level</td><td style="border-bottom:1px solid #eee;">{{ $customize->experience ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Travel Style</td><td style="border-bottom:1px solid #eee;">{{ $customize->travel_style ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Travel Arrangement</td><td style="border-bottom:1px solid #eee;">{{ $customize->arrangement ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Travel Pace</td><td style="border-bottom:1px solid #eee;">{{ $customize->pace ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">Accommodation</td><td style="border-bottom:1px solid #eee;">{{ $customize->accommodation ?: '-' }}</td></tr>
                    <tr><td style="border-bottom:1px solid #eee; color:#666;">What Matters to the Traveler</td><td style="border-bottom:1px solid #eee;">{{ is_array($customize->matters) && count($customize->matters) ? implode(', ', $customize->matters) : '-' }}</td></tr>
                </table>
            </td>
        </tr>

        {{-- Additional Information --}}
        <tr>
            <td style="padding:15px 30px 5px;">
                <h3 style="margin:0; padding-bottom:10px; font-size:16px; color:#222; border-bottom:1px solid #e5e7eb;">
                    6. Additional Information
                </h3>
            </td>
        </tr>
        <tr>
            <td style="padding:10px 30px 25px;">
                <p style="margin:0; font-size:13px; line-height:22px; color:#555; white-space:pre-wrap;">{{ $customize->additional_notes ?: '-' }}</p>
            </td>
        </tr>

        {{-- Footer --}}
        <tr>
            <td style="padding:20px 30px; text-align:center; background:#f8f8f8; border-top:1px solid #eeeeee;">
                <p style="margin:0 0 5px; font-size:13px; color:#555;">
                    {{ $setting->site_name ?? 'Satori' }}
                </p>
                <p style="margin:0; font-size:12px; line-height:20px; color:#777;">
                    Email: {{ $setting->email_primary ?? '-' }}
                </p>
            </td>
        </tr>
    </table>

</body>
</html>
