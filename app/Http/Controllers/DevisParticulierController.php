<?php

namespace App\Http\Controllers;

use App\Http\Requests\DevisParticulierRequest;
use App\Services\DevisParticulierService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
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
                ['cart' => $validatedData['cart']] // Stocker le cart comme JSON
            );

            $snakCaseFlattenedData = $this->convertKeysToSnakeCase($flattenedData);
            $particulierQuote = $this->devisParticulierService->storeDevisParticulier($snakCaseFlattenedData);

            return response()->json([
                'success' => true,
                'message' => 'Devis enregistré avec succès',
                'devis' => $particulierQuote
            ], 201); // 201 pour Created

        } catch (\Illuminate\Database\QueryException $e) {
            // Gérer les erreurs liées à la base de données (détail journalisé, jamais renvoyé)
            Log::error("Échec de l'enregistrement du devis", ['exception' => $e]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de l\'enregistrement du devis.'
            ], 500); // 500 pour erreur interne du serveur

        } catch (\Exception $e) {
            // Gérer toutes les autres exceptions (détail journalisé, jamais renvoyé)
            Log::error("Échec de l'enregistrement du devis", ['exception' => $e]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur inattendue est survenue.'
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
