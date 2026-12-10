<?php

namespace Tests\Concerns;

use App\Services\JwtService;

/**
 * Données et en-têtes partagés par les tests de l'API (devis, newsletter).
 */
trait DonneesDevis
{
    /** En-têtes d'un appel de l'API avec un jeton valide, comme le fait le front. */
    protected function entetesJwt(?string $jeton = null): array
    {
        return [
            'Authorization' => 'Bearer '.($jeton ?? JwtService::generate()),
            'Accept' => 'application/json',
        ];
    }

    protected function devisParticulier(array $surcharges = []): array
    {
        return array_replace_recursive([
            'eventDetails' => [
                'eventDate' => '2027-06-12',
                'eventLocation' => 'Paris',
                'guestsNumber' => 80,
                'email' => 'client@example.test',
            ],
            'information' => [
                'firstName' => 'Jean',
                'lastName' => 'Dupont',
                'phone' => '0600000000',
            ],
            'locationEvent' => [
                'roomName' => 'Salle des fêtes',
                'address' => '1 rue de la Paix',
                'city' => 'Paris',
                'postalCode' => '75001',
                'startTime' => '18:00',
            ],
            'decouverte' => [
                'eventType' => 'Mariage',
                'objective' => 'Instagram',
                'specialRequest' => 'Fond doré',
            ],
            'cart' => [[
                'borne' => ['name' => 'Photobooth'],
                'formule' => ['name' => 'Essentielle', 'price' => 390],
                'options' => [['name' => "Livre d'or", 'price' => 50, 'quantity' => 1]],
                'packs' => [['name' => 'Pack déco', 'price' => 80]],
            ]],
        ], $surcharges);
    }

    protected function devisPro(array $surcharges = []): array
    {
        return array_replace_recursive([
            'information' => [
                'firstName' => 'Anne',
                'lastName' => 'Martin',
                'email' => 'pro@example.test',
                'phone' => '0600000001',
                'institutionName' => 'ACME',
                'role' => 'RH',
            ],
            'eventDetails' => [
                'eventLocation' => 'Paris',
                'eventDate' => '2027-05-10',
                'address' => '2 avenue des Champs',
                'city' => 'Paris',
                'postalCode' => '75008',
                'guestsNumber' => 200,
                'eventType' => 'Séminaire',
                'startTime' => '09:00',
                'endTime' => '18:00',
            ],
            'besoins' => [
                'service' => '360',
                'objective' => 'Animer la soirée',
                'budget' => 1500,
                'format' => 'Journée',
                'specialRequest' => null,
            ],
        ], $surcharges);
    }
}
