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
        'event_date' => 'datetime',
    ];

    protected $fillable = [
        'event_date', 'event_location', 'guests_number', 'email',
        'first_name', 'last_name',  'phone',
        'room_name', 'address', 'city', 'postal_code', 'start_time',
        'objective', 'event_type',  'special_request',
        'cart',
    ];

    // Mutateur pour décoder le champ `cart` en array lors de l'accès
    public function getCartAttribute($value)
    {
        return json_decode($value, true); // Décoder le JSON en array
    }

    // Accessor pour s'assurer que lors de la sauvegarde dans la base de données, `cart` est converti en JSON
    public function setCartAttribute($value)
    {
        $this->attributes['cart'] = json_encode($value); // Encoder le tableau en JSON
    }
}
