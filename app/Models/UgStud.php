<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UgStud extends Model
{
    protected $table = 'ug_stud';

    public $timestamps = false; // 🔥 REQUIRED

    protected $fillable = [
        'user_id',
        'name',
        'enrollment',
        'mobile',
        'email',
        'course',
        'college',
        'university',
        'score_type',
        'score',
    ];
}
