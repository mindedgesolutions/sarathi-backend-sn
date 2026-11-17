<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Board extends Model
{
    protected $table = 'ss_board_master';

    protected $fillable = [
        'code',
        'description',
        'brief_description',
        'board_code',
        'class_code',
        'active_status'
    ];
}
