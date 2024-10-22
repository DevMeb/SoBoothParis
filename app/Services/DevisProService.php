<?php

namespace App\Services;

use App\Models\DevisPro;

class DevisProService
{
    public function storeDevisPro($validatedData)
    {
        $devisPro = DevisPro::create($validatedData);

        return $devisPro;
    }

}
