<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Relationship extends Model
{
    protected $table = 'ss_guardian_relation_master';

    protected $fillable = ['code', 'description', 'active_status'];
}
