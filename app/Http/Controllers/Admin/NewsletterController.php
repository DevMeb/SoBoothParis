<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class NewsletterController extends Controller
{
    /**
     * Affiche la liste des emails inscrits à la newsletter avec des filtres.
     */
    public function index(Request $request): \Illuminate\View\View
    {
        $newsletters = $this->applyFilters($request)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.newsletter.index', compact('newsletters'));
    }

    /**
     * Exporte les emails inscrits au format CSV avec les filtres appliqués.
     */
    public function export(Request $request): \Symfony\Component\HttpFoundation\Response
    {
        $newsletters = $this->applyFilters($request)->get();

        $csvContent = $this->generateCsv($newsletters);

        $fileName = 'newsletters_' . now()->format('Y-m-d_H-i-s') . '.csv';

        return Response::make($csvContent, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ]);
    }

    /**
     * Applique les filtres de recherche et de statut.
     */
    private function applyFilters(Request $request): \Illuminate\Database\Eloquent\Builder
    {
        $query = Newsletter::query();

        // Filtre par email
        if ($search = $request->input('search')) {
            $query->where('email', 'like', "%{$search}%");
        }

        // Filtre par statut d'inscription
        if ($filter = $request->input('filter')) {
            $query->where('is_active', $filter === 'active');
        }

        return $query;
    }

    /**
     * Génère le contenu CSV pour les emails.
     */
    private function generateCsv($newsletters): string
    {
        $csv = fopen('php://temp', 'w');

        // Ajouter le BOM pour Excel
        fprintf($csv, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // En-tête du fichier CSV
        fputcsv($csv, ['Email', 'Actif', 'Date Désinscription', 'Date Inscription']);

        // Contenu du fichier CSV
        foreach ($newsletters as $newsletter) {
            fputcsv($csv, [
                $newsletter->email,
                $newsletter->is_active ? 'Oui' : 'Non',
                $newsletter->unsubscribed_at ? $newsletter->unsubscribed_at->format('d/m/Y H:i') : '—',
                $newsletter->created_at->format('d/m/Y H:i'),
            ]);
        }

        rewind($csv);
        $csvContent = stream_get_contents($csv);
        fclose($csv);

        return $csvContent;
    }
}
