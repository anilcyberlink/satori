<?php

namespace App\Models\Team;

use Illuminate\Database\Eloquent\Model;
use App\Models\Team\TeamModel;

class TeamCategory extends Model
{
    protected $table = 'cl_team_categories';
    protected $fillable = [
        'category',
        'picture',
        'ordering',
        'content',
        'caption',
        'uri',
        'team_parent',
        'status'
    ];

    public function teams()
    {
        return $this->hasMany(TeamModel::class, 'team_category', 'id');
    }
}
