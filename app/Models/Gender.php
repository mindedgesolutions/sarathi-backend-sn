<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gender extends Model
{
    protected $table = 'ss_gender_master';

    protected $fillable = ['code', 'description', 'active_status'];
}
