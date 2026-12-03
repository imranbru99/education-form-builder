<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationFormBuilderCash extends Model
{
    protected $table = 'b0376_cash';

    protected $fillable = ['currency_code', 'late_fee', 'due_on', 'tax_amount', 'paid_amount', 'method_name'];

    protected $casts = ['late_fee' => 'decimal:2', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
