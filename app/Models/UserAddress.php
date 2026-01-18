<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    protected $fillable = [
    'user_id', 'label', 'recipient_name', 'phone', 'address', 'note', 'is_primary'
];
}
