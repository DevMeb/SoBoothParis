<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsletterRequest;
use App\Services\NewsletterService;
use Illuminate\Http\JsonResponse;

class NewsletterController extends Controller
{
    protected $newsletterService;

    /**
     * Injecter le service dans le contrôleur.
     */
    public function __construct(NewsletterService $newsletterService)
    {
        $this->newsletterService = $newsletterService;
    }

    /**
     * Inscrire un utilisateur à la newsletter.
     */
    public function subscribe(NewsletterRequest $request): JsonResponse
    {
        $newsletter = $this->newsletterService->subscribe($request->input('email'));

        return response()->json([
            'message' => 'Inscription réussie à la newsletter.',
            'data' => $newsletter,
        ]);
    }
}
