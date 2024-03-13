<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LocalitéFormRequest;
use App\Models\Localité;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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

            $localité->imageUrl = $this->generateImageUrl($localité->image);
        }

        return $localités;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.localité.form', [ 
            'localité' => new Localité(),
            'images' => $this->transformImagesUrl(Localité::all(['id', 'image'])->toArray())
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LocalitéFormRequest $request)
    {
        $data = $this->prepareLocalitéData($request);
        $data['image'] = $this->handleImagePath(new Localité(), $request);
        
        //dd($data);

        Localité::create($data);

        return to_route('admin.localité.index')
            ->with('success', "La localité a bien été créée");
    }

    private function prepareLocalitéData(LocalitéFormRequest $request) {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        return $data;
    }

    private function handleImagePath(Localité $localité, LocalitéFormRequest $request) {
        $data = $request->validated();
    
        // Gère le nouveau téléchargement d'image
        if (isset($data['image'])) {
            $image = $data['image'];
    
            // Si l'image actuelle existe, la supprime
            if ($localité->image) {
                Storage::disk('public')->delete($localité->image);
            }
    
            // Stocke et retourne le nouveau chemin de l'image
            return $image->store('localité', 'public');
        }
    
        // Gère le cas où un chemin d'image existant est fourni
        return $data['imagePath'] ?? null;
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Localité $localité)
    {
        return view('admin.localité.form', [ 
            'localité' => $localité,
            'images' => $this->transformImagesUrl(Localité::all(['id', 'image'])->toArray()) 
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LocalitéFormRequest $request, Localité $localité)
    {
        $data = $this->prepareLocalitéData($request);
        $data['image'] = $this->handleImagePath($localité, $request);

        $localité->update($data);
        
        return to_route('admin.localité.index')
            ->with('success', "La localité a bien été modifié");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Localité $localité)
    {
        // Vérifier si une autre localité utilise la même image
        $imageIsUsedByAnotherLocalité = Localité::where('image', $localité->image)->where('id', '!=', $localité->id)->exists();

        // Si l'image n'est pas utilisée ailleurs, la supprimer
        if (!$imageIsUsedByAnotherLocalité) {
            $this->deleteImageIfExists($localité->image);
        }

        $localité->delete();

        return to_route('admin.localité.index')->with('success', "La localité a bien été supprimée");
    }

    private function deleteImageIfExists($imagePath) {
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
    }

    private function transformImagesUrl(array $imagesPath) {
        $imagesSelect = [];
    
        foreach ($imagesPath as $imagePath) {
            $imageSelect = [
                'id' => $imagePath['id'],
                'name' => 'Image numéro ' . $imagePath['id'],
                'pathUrl' => $this->generateImageUrl($imagePath['image']),
                'path' => $imagePath['image'],
            ];
    
            $imagesSelect[] = $imageSelect;
        }
    
        return $imagesSelect;
    }
    

    private function generateImageUrl(string $imagePath) {
        return Storage::disk('public')->url($imagePath);
    }
}
