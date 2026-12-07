<?php

namespace App\Models\Settings;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasSeo;

class SettingModel extends Model
{
    use HasSeo;

    protected $table = 'cl_settings';

    protected $fillable = [
        'site_name',
        'phone',
        'mobile',
        'whatsapp',
        'email_primary',
        'email_secondary',
        'address',
        'po_box',
        'reg_no',
        'license_no',
        'google_map',
        'google_map2',
        'facebook_link',
        'twitter_link',
        'linkedin_link',
        'youtube_link',
        'instagram_link',
        'tiktok_link',
        'establish',
        'support',
        'experience',
        'referals',
        'overseas',
        'copyright_text',
        'footer_brief',
        'office_hour',
        'invitation'
    ];

}
