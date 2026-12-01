<?php

namespace App\Models\Team;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasSeo;
use App\Models\Team\TeamCategory;

class TeamModel extends Model
{
    use HasSeo;
    protected $table = 'cl_team';
    protected $fillable = [
        'name',
        'uri',
        'position',
        'team_category',
        'phone',
        'email',
        'description',
        'brief',
        'status',
        'ordering',
        'thumbnail',
        'document',
        'show_in_home',
        'instagram_url',
        'twitter_url'
    ];

    public function certificates()
    {
        return $this->hasMany('App\Models\Team\Certificates', 'team_id');
    }
    public function extrainfos()
    {
        return $this->hasMany('App\Models\Team\ExtraInfo', 'team_id');
    }
    public function teamCategory()
    {
        return $this->belongsTo(TeamCategory::class, 'team_category', 'id');
    }
}
