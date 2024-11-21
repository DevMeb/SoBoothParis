<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LocalitéFormRequest;
use App\Models\Localité;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LocalitéController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $localités = Localité::orderBy('created_at', 'desc')->paginate(10);
        $this->attachImageUrls($localités);

        return view('admin.localité.index', compact('localités'));
    }

    /**
     * Attach image URLs to a collection of localités.
     */
    private function attachImageUrls($localités)
    {
        foreach ($localités as $localité) {
            $localité->imageUrl = $this->generateImageUrl($localité->image);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $localité = new Localité();
        $images = $this->prepareImagesForSelect();

        return view('admin.localité.form', compact('localité', 'images'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LocalitéFormRequest $request)
    {
        $data = $this->prepareLocalitéData($request);
        $data['image'] = $this->handleImagePath($request);

        Localité::create($data);

        return to_route('admin.localité.index')->with('success', "La localité a bien été créée");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Localité $localité)
    {
        $images = $this->prepareImagesForSelect();

        return view('admin.localité.form', compact('localité', 'images'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LocalitéFormRequest $request, Localité $localité)
    {
        $data = $this->prepareLocalitéData($request);
        $data['image'] = $this->handleImagePath($request, $localité);

        $localité->update($data);

        return to_route('admin.localité.index')->with('success', "La localité a bien été modifiée");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Localité $localité)
    {
        $this->deleteImageIfUnused($localité->image, $localité->id);
        $localité->delete();

        return to_route('admin.localité.index')->with('success', "La localité a bien été supprimée");
    }

    /**
     * Prepare data for storing/updating a localité.
     */
    private function prepareLocalitéData(LocalitéFormRequest $request)
    {
        return array_merge(
            $request->validated(),
            ['slug' => Str::slug($request->input('name'))]
        );
    }

    /**
     * Handle image upload or selection for a localité.
     */
    private function handleImagePath(LocalitéFormRequest $request, ?Localité $localité = null)
    {
        $data = $request->validated();

        // Upload a new image
        if (isset($data['image'])) {
            if ($localité && $localité->image) {
                $this->deleteImageIfUnused($localité->image, $localité->id);
            }
            return $data['image']->store('localité', 'public');
        }

        // Use an existing image
        return $data['imagePath'] ?? $localité->image ?? null;
    }

    /**
     * Delete an image if it's not used by another localité.
     */
    private function deleteImageIfUnused($imagePath, $excludedId)
    {
        if (!$imagePath) {
            return;
        }

        $isImageUsed = Localité::where('image', $imagePath)
            ->where('id', '!=', $excludedId)
            ->exists();

        if (!$isImageUsed) {
            Storage::disk('public')->delete($imagePath);
        }
    }

    /**
     * Prepare images for the select component.
     */
    private function prepareImagesForSelect()
    {
        return Localité::select('id', 'image')->get()->map(function ($localité) {
            return [
                'id' => $localité->id,
                'name' => 'Image numéro ' . $localité->id,
                'path' => $localité->image,
                'pathUrl' => $this->generateImageUrl($localité->image),
            ];
        })->toArray();
    }

    /**
     * Generate a public URL for an image.
     */
    private function generateImageUrl($imagePath)
    {
        return $imagePath ? Storage::disk('public')->url($imagePath) : null;
    }
}
