<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DevisPro extends Model
{
    use HasFactory;

    protected $table = 'devis_pro';

    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone', 'institution_name', 'role',
        'event_location', 'event_date', 'address', 'city', 'postal_code', 
        'guests_number', 'event_type', 'start_time', 'end_time', 'service',
        'objective', 'budget', 'format', 'special_request'
    ];

    protected $casts = [
        'event_date' => 'datetime',
    ];
    
}
