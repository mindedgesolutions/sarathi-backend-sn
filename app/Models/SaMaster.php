<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaMaster extends Model
{
    protected $fillable = [
        'is_parent',
        'name',
        'parent_id',
        'board_name',
        'board_code',
        'active',
        'sort_order'
    ];
}
