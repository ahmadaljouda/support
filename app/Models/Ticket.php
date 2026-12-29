<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_email',
        'subject',
        'description',
        'image_path',
        'status',
        'reply',
        'tracking_token',
    ];
}