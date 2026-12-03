<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationFormBuilderSupply extends Model
{
    protected $table = 'b0376_supply';

    protected $fillable = ['contact_name', 'min_order', 'warehouse_name', 'currency_code', 'pack_qty', 'next_delivery'];

    protected $casts = ['next_delivery' => 'date'];
}
