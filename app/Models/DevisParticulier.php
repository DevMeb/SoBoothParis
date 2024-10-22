<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DevisParticulier extends Model
{
    use HasFactory;

    // Permet de caster la colonne 'cart' en JSON
    protected $casts = [
        'cart' => 'array',
    ];

    protected $fillable = [
        'event_date', 'event_location', 'guests_number', 'email',
        'first_name', 'last_name',  'phone',
        'room_name', 'address', 'city', 'postal_code', 'start_time',
        'objective', 'event_type',  'special_request',
        'cart',
    ];
}
