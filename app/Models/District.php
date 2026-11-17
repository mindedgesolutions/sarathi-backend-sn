<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $table = 'ss_district_master';

    protected $fillable = [
        'dist_id_pk',
        'dist_id_bs',
        'state_id_fk',
        'schcd',
        'dist_name',
        'active_status',
        'district_name_alias'
    ];
}
