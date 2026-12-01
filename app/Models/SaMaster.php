<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaMaster extends Model
{
    protected $fillable = [
        'is_parent',
        'name',
        'slug',
        'parent_id',
        'board_name',
        'board_code',
        'active',
        'sort_order'
    ];

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id', 'id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id', 'id');
    }
}
