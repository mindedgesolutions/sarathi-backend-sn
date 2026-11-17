<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassMaster extends Model
{
    protected $table = 'ss_class_master';

    protected $fillable = ['code', 'description', 'active_status'];
}
