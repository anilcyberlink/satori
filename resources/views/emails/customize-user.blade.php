
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Trip Request Received</title>
</head>
<body style="margin:0; padding:20px 10px; background:#f4f5f7; font-family:Arial, Helvetica, sans-serif; color:#333;">

    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:650px; margin:0 auto; background:#ffffff; border:1px solid #e5e7eb;">

        {{-- Header --}}
        <tr>
            <td style="padding:25px 30px; text-align:center; border-bottom:1px solid #eeeeee;">
                <img src="{{ asset('theme-assets/img/logo/logo.webp') }}"
                     alt="{{ $setting->site_name ?? 'Satori' }}"
                     style="width:150px; max-width:100%; height:auto;">
            </td>
        </tr>

        {{-- Confirmation --}}
        <tr>
            <td style="padding:35px 30px 20px; text-align:center;">
                <h2 style="margin:0 0 12px; font-size:24px; color:#222;">
                    Thank You, {{ $customize->full_name }}!
                </h2>
                <p style="margin:0; font-size:15px; line-height:25px; color:#666;">
                    We have successfully received your custom trip request.
                    Our travel team will review your preferences and get in touch with you shortly.
                </p>
            </td>
        </tr>

        {{-- Request Summary --}}
        <tr>
            <td style="padding:15px 30px;">
                <h3 style="margin:0 0 15px; font-size:17px; color:#222;">
                    Your Trip Request Summary
                </h3>

                <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse; font-size:14px;">
                    <tr>
                        <td width="40%" style="background:#f8f8f8; border-bottom:1px solid #eee; color:#666;">Destination</td>
                        <td style="border-bottom:1px solid #eee;">{{ $customize->destination ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="background:#f8f8f8; border-bottom:1px solid #eee; color:#666;">Trip Types</td>
                        <td style="border-bottom:1px solid #eee;">{{ is_array($customize->trip_types) && count($customize->trip_types) ? implode(', ', $customize->trip_types) : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="background:#f8f8f8; border-bottom:1px solid #eee; color:#666;">Specific Place</td>
                        <td style="border-bottom:1px solid #eee;">{{ $customize->specific_place ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="background:#f8f8f8; border-bottom:1px solid #eee; color:#666;">Travel Timing</td>
                        <td style="border-bottom:1px solid #eee;">{{ ucfirst(str_replace('_', ' ', $customize->time_option ?: '-')) }}</td>
                    </tr>
                    <tr>
                        <td style="background:#f8f8f8; border-bottom:1px solid #eee; color:#666;">Travel Month</td>
                        <td style="border-bottom:1px solid #eee;">{{ $customize->travel_month ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="background:#f8f8f8; border-bottom:1px solid #eee; color:#666;">Arrival Date</td>
                        <td style="border-bottom:1px solid #eee;">{{ $customize->arrival_date ? $customize->arrival_date->format('d M Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="background:#f8f8f8; border-bottom:1px solid #eee; color:#666;">Departure Date</td>
                        <td style="border-bottom:1px solid #eee;">{{ $customize->departure_date ? $customize->departure_date->format('d M Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <td style="background:#f8f8f8; border-bottom:1px solid #eee; color:#666;">Travelers</td>
                        <td style="border-bottom:1px solid #eee;">{{ $customize->traveler_count ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="background:#f8f8f8; color:#666;">Travel Arrangement</td>
                        <td>{{ $customize->arrangement ?: '-' }}</td>
                    </tr>
                </table>
            </td>
        </tr>

        {{-- What Happens Next --}}
        <tr>
            <td style="padding:20px 30px;">
                <h3 style="margin:0 0 15px; font-size:17px; color:#222;">
                    What Happens Next?
                </h3>

                <table width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;">
                    <tr>
                        <td width="35" valign="top" style="padding:8px 0; color:#777; font-weight:bold;">01.</td>
                        <td style="padding:8px 0; line-height:22px;">
                            <strong>Request Review</strong><br>
                            Our team will review your travel preferences and requirements.
                        </td>
                    </tr>
                    <tr>
                        <td width="35" valign="top" style="padding:8px 0; color:#777; font-weight:bold;">02.</td>
                        <td style="padding:8px 0; line-height:22px;">
                            <strong>Personalized Planning</strong><br>
                            We will work on a suitable itinerary based on your interests and travel plans.
                        </td>
                    </tr>
                    <tr>
                        <td width="35" valign="top" style="padding:8px 0; color:#777; font-weight:bold;">03.</td>
                        <td style="padding:8px 0; line-height:22px;">
                            <strong>Get in Touch</strong><br>
                            Our team will contact you to discuss the details of your trip.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        {{-- Contact --}}
        <tr>
            <td style="padding:20px 30px; background:#f8f8f8; text-align:center;">
                <p style="margin:0 0 10px; font-size:15px; font-weight:bold; color:#333;">
                    Have Questions?
                </p>
                <p style="margin:0; font-size:13px; line-height:23px; color:#666;">
                    Feel free to contact our team if you have any questions or additional information to share.
                    <br>
                    Email:
                    <a style="color:#913E0A; text-decoration:none;">
                        {{ $setting->email_primary ?? '-' }}
                    </a>
                    <br>
                    Phone: {{ $setting->phone ?? '-' }}
                </p>

                @if(!empty($setting->site_name))
                    <p style="margin:20px 0 0; font-size:14px; font-weight:bold; color:#333;">
                        {{ $setting->site_name }}
                    </p>
                @endif

                <p style="margin:8px 0 0; font-size:11px; color:#999;">
                    Thank you for choosing us for your next adventure!
                </p>
            </td>
        </tr>

    </table>

</body>
</html>
