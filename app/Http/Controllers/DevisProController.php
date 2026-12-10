<?php

namespace App\Http\Controllers;

use App\Http\Requests\DevisProRequest;
use App\Services\DevisProService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DevisProController extends Controller
{
    protected $devisProService;

    public function __construct(DevisProService $devisProService)
    {
        $this->devisProService = $devisProService;
    }

    public function saveDevis(DevisProRequest $request): JsonResponse
    {
        try {
            //throw new Error('TEST ERROR DEVIS');
            // Valider et stocker les données
            $validatedData = $request->validated();

            $flattenedData = array_merge(
                $validatedData['information'],
                $validatedData['eventDetails'],
                $validatedData['besoins']
            );

            $snakCaseFlattenedData = $this->convertKeysToSnakeCase($flattenedData);
            
            $proQuote = $this->devisProService->storeDevisPro($snakCaseFlattenedData);

            return response()->json([
                'success' => true,
                'message' => 'Devis enregistré avec succès',
                'devis' => $proQuote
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
