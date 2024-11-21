<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DevisPro;

class DevisProController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $devisPro = DevisPro::orderBy('created_at', 'desc')->get();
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
