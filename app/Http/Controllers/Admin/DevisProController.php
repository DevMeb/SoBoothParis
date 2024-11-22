<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DevisPro;
use Illuminate\Http\Request;

class DevisProController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = DevisPro::query();

        // Filtrer par ID si un champ de recherche est renseigné
        if ($search = $request->input('search')) {
            $query->where('id', $search);
        }

        // Récupérer les devis avec pagination
        $devisPro = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.devis-pro.index', compact('devisPro'));
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $devisPro = DevisPro::findOrFail($id); 
        return view('admin.devis-pro.show', compact('devisPro'));
    }
}
