<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationStatus extends Model
{
    protected $table = 'ss_applicant_status_master';

    protected $fillable = [
        'status_code',
        'status_desc',
        'active_status'
    ];
}
