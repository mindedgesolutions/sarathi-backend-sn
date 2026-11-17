<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Religion extends Model
{
    protected $table = 'ss_religion_master';

    protected $fillable = ['code', 'description', 'active_status'];
}
