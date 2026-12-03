<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationFormBuilderCrew extends Model
{
    protected $table = 'b0376_crew';

    protected $fillable = ['station_name', 'skill_name', 'overtime_ok', 'crew_note', 'hourly_rate', 'hired_on'];

    protected $casts = ['overtime_ok' => 'boolean', 'hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
