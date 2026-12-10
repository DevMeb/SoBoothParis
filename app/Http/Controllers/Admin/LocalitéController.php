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
     * Affiche la liste des localités.
     */
    public function index()
    {
        $localités = Localité::latest()->paginate(5);

        $localités->setCollection(
            $localités->getCollection()->map(function ($localité) {
                $localité->imageUrl = $this->generateImageUrl($localité->image);
                return $localité;
            })
        );

        return view('admin.localité.index', compact('localités'));
    }

    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        $images = $this->prepareImagesForSelect();
        return view('admin.localité.form', ['localité' => new Localité(), 'images' => $images]);
    }

    /**
     * Enregistre une nouvelle localité.
     */
    public function store(LocalitéFormRequest $request)
    {
        $data = $this->prepareLocalitéData($request);
        Localité::create($data);

        return to_route('admin.localité.index')->with('success', "La localité a bien été créée.");
    }

    /**
     * Affiche le formulaire d'édition.
     */
    public function edit(Localité $localité)
    {
        $images = $this->prepareImagesForSelect();
        return view('admin.localité.form', compact('localité', 'images'));
    }

    /**
     * Met à jour une localité existante.
     */
    public function update(LocalitéFormRequest $request, Localité $localité)
    {
        $data = $this->prepareLocalitéData($request, $localité);
        $localité->update($data);

        return to_route('admin.localité.index')->with('success', "La localité a bien été modifiée.");
    }

    /**
     * Supprime une localité.
     */
    public function destroy(Localité $localité)
    {
        $this->deleteImageIfUnused($localité->image, $localité->id);
        $localité->delete();

        return to_route('admin.localité.index')->with('success', "La localité a bien été supprimée.");
    }

    /**
     * Prépare les données pour l'enregistrement ou la mise à jour.
     */
    private function prepareLocalitéData(LocalitéFormRequest $request, ?Localité $localité = null): array
    {
        return array_merge(
            $request->validated(),
            [
                'slug' => Str::slug($request->input('name')),
                'image' => $this->handleImagePath($request, $localité),
            ]
        );
    }

    /**
     * Gère le téléversement ou la sélection d'une image pour une localité.
     */
    private function handleImagePath(LocalitéFormRequest $request, ?Localité $localité = null): ?string
    {
        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('localité', 'public');

            // Supprime l'ancienne image si elle n'est pas utilisée ailleurs
            $this->deleteImageIfUnused($localité?->image, $localité?->id);

            return $newImagePath;
        }

        // Retourne l'image sélectionnée ou conserve l'existante
        return $request->input('imagePath', $localité?->image);
    }

    /**
     * Supprime une image si elle n'est pas utilisée par d'autres localités.
     */
    private function deleteImageIfUnused(?string $imagePath, ?int $excludedId): void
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
     * Prépare les images disponibles pour la sélection.
     */
    private function prepareImagesForSelect(): array
    {
        // Récupère les images distinctes
        $images = Localité::select('image')
            ->distinct() // S'assure que seules les images uniques sont sélectionnées
            ->get();

        // Mappe chaque image pour générer le tableau attendu
        return $images->map(fn ($localité) => [
            'name' => "Image disponible",
            'path' => $localité->image,
            'pathUrl' => $this->generateImageUrl($localité->image),
        ])->toArray();
    }


    /**
     * Génère une URL publique pour une image.
     */
    private function generateImageUrl(?string $imagePath): ?string
    {
        return $imagePath ? Storage::disk('public')->url($imagePath) : null;
    }
}
