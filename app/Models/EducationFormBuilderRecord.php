<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationFormBuilderRecord extends Model
{
    protected $table = 'b0376_record';

    protected $fillable = ['student_code', 'course_name', 'session_on', 'class_note', 'priority_band', 'channel_name'];

    protected $casts = ['session_on' => 'date'];
}
