<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationFormBuilderDiary extends Model
{
    protected $table = 'b0376_diary';

    protected $fillable = ['owner_name', 'severity', 'witness_name', 'attachment_ref', 'minutes_spent', 'next_step'];

    protected $casts = [];
}
