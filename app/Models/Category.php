<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'ss_category_master';

    protected $fillable = ['code', 'description', 'active_status'];
}
