<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    protected $table = 'ss_block_master';

    protected $fillable = [
        'block_id_pk',
        'dist_id_fk',
        'subdiv_id_fk',
        'schcd',
        'block_name',
        'active_status'
    ];
}
