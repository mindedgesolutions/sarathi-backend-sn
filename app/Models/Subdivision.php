<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subdivision extends Model
{
    protected $table = 'ss_subdiv_master';

    protected $fillable = [
        'subdiv_id_pk',
        'dist_id_fk',
        'schcd',
        'subdiv_name',
        'active_status'
    ];
}
