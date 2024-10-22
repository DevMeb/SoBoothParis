<?php

namespace App\Services;

use App\Models\DevisParticulier;

class DevisParticulierService
{
    public function storeDevisParticulier($validatedData)
    {
        $devisParticulier = DevisParticulier::create($validatedData);

        return $devisParticulier;
    }

}
