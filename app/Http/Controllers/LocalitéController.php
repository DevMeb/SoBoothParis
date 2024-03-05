<?php

namespace App\Http\Controllers;

use App\Models\Localité;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LocalitéController extends Controller
{
    public function index() {
        return view('localité.index', [ 'localités' => Localité::all() ]);
    }

    public function show(Localité $localité) {

        $localité->imagePath = Storage::disk('public')->url($localité->image);
        return view('localité.show', [ 'localité' => $localité ]);
    }
}
