<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DevisParticulier;

class DevisParticulierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = DevisParticulier::query();

        // Filtrer par ID si un champ de recherche est renseigné
        if ($search = $request->input('search')) {
            $query->where('id', $search);
        }

        // Récupérer les devis avec pagination
        $devisParticulier = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.devis-particulier.index', compact('devisParticulier'));
    }

    /**
     * Display the specified resource.
     */
    public function show(DevisParticulier $devisParticulier)
    {
        return view('admin.devis-particulier.show', compact('devisParticulier'));
    }
}
