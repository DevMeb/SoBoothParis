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
        $data = $this->handleUploadFile(new Localité(), $request);

        // Définir le slug dans le tableau $data
        $data['slug'] = Str::slug($data['name']);

        // Créer la localité en base de données avec le tableau $data
        $localité = Localité::create($data);

        return to_route('admin.localité.index')->with('success', "La localité a bien été créée");
    }

    private function handleUploadFile(Localité $localité, LocalitéFormRequest $request) {
        $data = $request->validated();

        if (array_key_exists('image', $data)) {
            $image = $request->validated('image');

            if ($image === null || $image->getError()) {
                return $data;
            }
    
            if ($localité->image) {
                Storage::disk('public')->delete($localité->image);
            }
    
            $data['image'] = $image->store('localité', 'public');
        } elseif(array_key_exists('imagePath', $data)) {
            $data['image'] = $data['imagePath'];
        }

        return $data;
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
        $localité->update($this->handleUploadFile($localité, $request));
        return to_route('admin.localité.index')
            ->with('success', "La localité a bien été modifié");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Localité $localité)
    {

        $localités = Localité::all('image')->except($localité->id)->toArray();
        $imageIsUsedByOtherLocalité = in_array($localité->image, array_column($localités, 'image'));

        //On supprime l'image si la localité la possède && si elle n'est pas utilisé par une autre localité 
        if ($localité->image && !$imageIsUsedByOtherLocalité) {
            Storage::disk('public')->delete($localité->image);
        }
        
        $localité->delete();
        return to_route('admin.localité.index')->with('success', "La localité a bien été supprimé");
    }

    private function transformImagesUrl(array $imagesPath) {

        $imagesSelect = [];

        $imageSelect = [];

        foreach($imagesPath as $imagePath) {
            $imageSelect['id'] = $imagePath['id'];
            $imageSelect['name'] = 'Image numéro ' . $imagePath['id'];
            $imageSelect['pathUrl'] = $this->generateImageUrl($imagePath['image']);
            $imageSelect['path'] = $imagePath['image'];
            
            $imagesSelect[] = $imageSelect;
        }

        return $imagesSelect;
    }

    private function generateImageUrl(string $imagePath) {
        return Storage::disk('public')->url($imagePath);
    }
}
