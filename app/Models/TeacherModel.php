<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherModel extends Model
{
    protected $table = 'tbl_teachers';
    protected $fillable = [
        "full_name",
        "gender",
        "skill",
        "dob",
        "salary"
    ];
}
