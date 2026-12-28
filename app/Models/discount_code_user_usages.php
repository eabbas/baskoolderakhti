<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class discount_code_user_usages extends Model
{
    public $fillable=[
        'id',
        'phoneNumber',
        'discunt_code_id',
        'user_usage_count',
    ];
}
