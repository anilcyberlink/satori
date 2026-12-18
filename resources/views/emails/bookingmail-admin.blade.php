<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Trip Booking</title>
</head>

<body
    style="margin:0; padding:20px 10px; background-color:#f4f5f7; font-family:Arial, Helvetica, sans-serif; color:#333;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0"
        style="max-width:700px; margin:0 auto; background:#ffffff; border:1px solid #e5e7eb;">
        <tr>
            <td style="padding:25px 30px; text-align:center; border-bottom:1px solid #eeeeee;">
                <img src="{{ asset('theme-assets/img/logo/logo.webp') }}"
                    alt="{{ $setting->site_name ?? 'Satori Adventures' }}"
                    style="width:150px; max-width:100%; height:auto;">
            </td>
        </tr>
        <tr>
            <td style="padding:25px 30px 10px;">
                <h2 style="margin:0 0 10px; font-size:22px; color:#222;">New Trip Booking</h2>
                <p style="margin:0; font-size:14px; line-height:22px; color:#666;">A new trip booking request has been
                    submitted through your website. Please review the booking details below and follow up with the
                    customer.</p>
                <p style="margin:12px 0 0; font-size:13px; color:#777;"><strong>Booking Date:</strong>
                    {{ $data->created_at ? $data->created_at->format('d M Y, h:i A') : '-' }}</p>
                <p style="margin:5px 0 0; font-size:13px; color:#777;"><strong>Booking Reference:</strong>
                    #{{ $data->id }}</p>
            </td>
        </tr>
        <tr>
            <td style="padding:15px 30px 5px;">
                <h3 style="margin:0; padding-bottom:10px; font-size:16px; color:#222; border-bottom:1px solid #e5e7eb;">
                    1. Trip Information</h3>
            </td>
        </tr>
        <tr>
            <td style="padding:5px 30px 15px;">
                <table width="100%" cellpadding="9" cellspacing="0" style="border-collapse:collapse; font-size:13px;">
                    <tr>
                        <td width="40%" style="border-bottom:1px solid #eee; color:#666;">Trip Name</td>
                        <td style="border-bottom:1px solid #eee;">{{ $data->trip_title ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border-bottom:1px solid #eee; color:#666;">Schedule ID</td>
                        <td style="border-bottom:1px solid #eee;">{{ $data->schedule_id ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border-bottom:1px solid #eee; color:#666;">Arrival Date</td>
                        <td style="border-bottom:1px solid #eee;">
                            {{ $data->arrival_date ? \Carbon\Carbon::parse($data->arrival_date)->format('d M Y') : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td style="border-bottom:1px solid #eee; color:#666;">Departure Date</td>
                        <td style="border-bottom:1px solid #eee;">
                            {{ $data->departure_date ? \Carbon\Carbon::parse($data->departure_date)->format('d M Y') : '-' }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding:15px 30px 5px;">
                <h3 style="margin:0; padding-bottom:10px; font-size:16px; color:#222; border-bottom:1px solid #e5e7eb;">
                    2. Customer Information</h3>
            </td>
        </tr>
        <tr>
            <td style="padding:5px 30px 15px;">
                <table width="100%" cellpadding="9" cellspacing="0" style="border-collapse:collapse; font-size:13px;">
                    <tr>
                        <td width="40%" style="border-bottom:1px solid #eee; color:#666;">Full Name</td>
                        <td style="border-bottom:1px solid #eee;">{{ $data->full_name ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border-bottom:1px solid #eee; color:#666;">Email Address</td>
                        <td style="border-bottom:1px solid #eee;">{{ $data->email ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border-bottom:1px solid #eee; color:#666;">Phone Number</td>
                        <td style="border-bottom:1px solid #eee;">{{ $data->phone ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border-bottom:1px solid #eee; color:#666;">Address</td>
                        <td style="border-bottom:1px solid #eee;">{{ $data->address ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border-bottom:1px solid #eee; color:#666;">Country</td>
                        <td style="border-bottom:1px solid #eee;">{{ $data->country ?: '-' }}</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding:15px 30px 5px;">
                <h3 style="margin:0; padding-bottom:10px; font-size:16px; color:#222; border-bottom:1px solid #e5e7eb;">
                    3. Traveller Information</h3>
            </td>
        </tr>
        <tr>
            <td style="padding:5px 30px 15px;">
                <table width="100%" cellpadding="9" cellspacing="0" style="border-collapse:collapse; font-size:13px;">
                    <tr>
                        <td width="40%" style="border-bottom:1px solid #eee; color:#666;">Total Travellers</td>
                        <td style="border-bottom:1px solid #eee;">{{ $data->total_travellers ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border-bottom:1px solid #eee; color:#666;">Adults</td>
                        <td style="border-bottom:1px solid #eee;">{{ $data->adult_pax ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border-bottom:1px solid #eee; color:#666;">Children</td>
                        <td style="border-bottom:1px solid #eee;">{{ $data->children_pax ?? '-' }}</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding:15px 30px 5px;">
                <h3 style="margin:0; padding-bottom:10px; font-size:16px; color:#222; border-bottom:1px solid #e5e7eb;">
                    4. Contact Preferences</h3>
            </td>
        </tr>
        <tr>
            <td style="padding:5px 30px 15px;">
                <table width="100%" cellpadding="9" cellspacing="0" style="border-collapse:collapse; font-size:13px;">
                    <tr>
                        <td width="40%" style="border-bottom:1px solid #eee; color:#666;">WhatsApp / Viber Number
                        </td>
                        <td style="border-bottom:1px solid #eee;">{{ $data->whatsapp_viber ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="border-bottom:1px solid #eee; color:#666;">Preferred Contact Method</td>
                        <td style="border-bottom:1px solid #eee;">
                            {{ $data->preferred_contact_method ? ucfirst(str_replace('_', ' ', $data->preferred_contact_method)) : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td style="border-bottom:1px solid #eee; color:#666;">Preferred Contact Detail</td>
                        <td style="border-bottom:1px solid #eee;">{{ $data->preferred_contact_detail ?: '-' }}</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding:15px 30px 5px;">
                <h3 style="margin:0; padding-bottom:10px; font-size:16px; color:#222; border-bottom:1px solid #e5e7eb;">
                    5. Payment Information</h3>
            </td>
        </tr>
        <tr>
            <td style="padding:5px 30px 15px;">
                <table width="100%" cellpadding="9" cellspacing="0" style="border-collapse:collapse; font-size:13px;">
                    <tr>
                        <td width="40%" style="border-bottom:1px solid #eee; color:#666;">Payment Method</td>
                        <td style="border-bottom:1px solid #eee;">
                            {{ $data->payment_method ? ucfirst(str_replace('_', ' ', $data->payment_method)) : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td style="border-bottom:1px solid #eee; color:#666;">Payment Option</td>
                        <td style="border-bottom:1px solid #eee;">
                            {{ $data->payment_option ? ucfirst(str_replace('_', ' ', $data->payment_option)) : '-' }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding:15px 30px 5px;">
                <h3 style="margin:0; padding-bottom:10px; font-size:16px; color:#222; border-bottom:1px solid #e5e7eb;">
                    6. Additional Remarks</h3>
            </td>
        </tr>
        <tr>
            <td style="padding:10px 30px 25px;">
                <p style="margin:0; font-size:13px; line-height:22px; color:#555; white-space:pre-wrap;">
                    {{ $data->remark ?: '-' }}</p>
            </td>
        </tr>
        <tr>
            <td style="padding:20px 30px; text-align:center; background:#f8f8f8; border-top:1px solid #eeeeee;">
                <p style="margin:0 0 5px; font-size:13px; color:#555;">{{ $setting->site_name ?? 'Satori Adventures' }}
                </p>
                <p style="margin:0; font-size:12px; line-height:20px; color:#777;">Email:
                    {{ $setting->email_primary ?? '-' }}</p>
            </td>
        </tr>
    </table>
</body>

</html>
