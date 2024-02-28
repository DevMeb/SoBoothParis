<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LocalitéFormRequest;
use App\Models\Localité;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class LocalitéController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.localité.index', [
            'localités' => $this->getImageUrl(
                Localité::orderBy('created_at', 'desc')->paginate(10)
            )
        ]);
    }

    //Generate image url for image
    private function getImageUrl(LengthAwarePaginator $localités) {

        foreach($localités as $localité) {

            $localité->imageUrl = Storage::disk('public')->url($localité->image);
        }

        return $localités;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $localité = new Localité();
        return view('admin.localité.form', [ 'localité' => $localité ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LocalitéFormRequest $request)
    {
        $data = $request->validated();
        $image = $request->validated('image');

        if ($image !== null && !$image->getError()) {
            $data['image'] = $image->store('localité', 'public');
        }

        $localité = Localité::create($data);
        return to_route('admin.localité.index')->with('success', "La localité à bien été crée");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
