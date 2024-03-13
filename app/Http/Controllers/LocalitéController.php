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

    public function show(string $slug, Localité $localité) {

        if ($slug !== $localité->slug) {
            return to_route('property.show', ['slug' => $localité->slug, 'localité' => $localité]);
        }
        
        $localité->imagePath = Storage::disk('public')->url($localité->image);
        return view('localité.show', [ 'localité' => $localité ]);
    }
}
