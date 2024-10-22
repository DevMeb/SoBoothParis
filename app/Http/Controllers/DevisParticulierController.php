<?php

namespace App\Http\Controllers;

use App\Http\Requests\DevisParticulierRequest;
use App\Services\DevisParticulierService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class DevisParticulierController extends Controller
{
    protected $devisParticulierService;

    public function __construct(DevisParticulierService $devisParticulierService)
    {
        $this->devisParticulierService = $devisParticulierService;
    }

    public function saveDevis(DevisParticulierRequest $request): JsonResponse
    {
        try {
            $validatedData = $request->validated();


            $flattenedData = array_merge(
                $validatedData['eventDetails'],
                $validatedData['information'],
                $validatedData['locationEvent'],
                $validatedData['decouverte'],
                ['cart' => json_encode($validatedData['cart'])] // Stocker le cart comme JSON
            );

            $snakCaseFlattenedData = $this->convertKeysToSnakeCase($flattenedData);
            $particulierQuote = $this->devisParticulierService->storeDevisParticulier($snakCaseFlattenedData);

            return response()->json([
                'success' => true,
                'message' => 'Devis enregistré avec succès',
                'data' => $particulierQuote
            ], 201); // 201 pour Created

        } catch (\Illuminate\Database\QueryException $e) {
            // Gérer les erreurs liées à la base de données
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de l\'enregistrement du devis.',
                'error' => $e->getMessage()
            ], 500); // 500 pour erreur interne du serveur

        } catch (\Exception $e) {
            // Gérer toutes les autres exceptions
            return response()->json([
                'success' => false,
                'message' => 'Une erreur inattendue est survenue.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Convertir les clés d'un tableau du format camelCase au format snake_case
     */
    private function convertKeysToSnakeCase(array $data)
    {
        $formatted = [];
        foreach ($data as $key => $value) {
            $formatted[Str::snake($key)] = $value;
        }
        return $formatted;
    }
}
