<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationFormBuilderParty extends Model
{
    protected $table = 'b0376_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'active_student', 'open_balance', 'renewal_on'];

    protected $casts = ['active_student' => 'boolean', 'open_balance' => 'decimal:2', 'renewal_on' => 'date'];
}
