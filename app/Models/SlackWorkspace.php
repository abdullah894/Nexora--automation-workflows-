<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlackWorkspace extends Model
{
    protected $fillable = [
        'team_id',
        'team_name',
        'access_token',
    ];
}