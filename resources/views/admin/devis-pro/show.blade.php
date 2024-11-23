@extends('app')

@section('title', "Détail du devis PRO #{$devisPro->id}")

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-4">
    <!-- Header Section -->
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900">Détail du devis PRO</h1>
            <p class="mt-2 text-sm text-gray-700">Informations complètes du devis #{{ $devisPro->id }}.</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <a href="{{ route('admin.devis-pro.index') }}" 
               class="block rounded-md bg-gray-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-gray-500">
                Retour à la liste
            </a>
        </div>
    </div>

    <!-- Details Section -->
    <div class="mt-6 border-t border-gray-200 pt-4">
        <!-- Coordonnées personnelles -->
        <h2 class="text-lg font-medium text-gray-900 border-b pb-2 mb-4">Coordonnées personnelles</h2>
        <dl class="divide-y divide-gray-200">
            @foreach([
                'Nom complet' => $devisPro->first_name . ' ' . $devisPro->last_name,
                'Email' => $devisPro->email,
                'Téléphone' => $devisPro->phone,
                'Institution' => $devisPro->institution_name,
                'Rôle' => $devisPro->role,
            ] as $label => $value)
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:py-5">
                    <dt class="text-sm font-medium text-gray-500">{{ $label }}</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>

        <!-- Informations sur l'événement -->
        <h2 class="text-lg font-medium text-gray-900 border-b pb-2 mb-4 mt-6">Informations sur l'événement</h2>
        <dl class="divide-y divide-gray-200">
            @foreach([
                'Lieu de l\'événement' => $devisPro->event_location,
                'Date de l\'événement' => $devisPro->event_date ? $devisPro->event_date->format('d/m/Y') : '—',
                'Nombre d\'invités' => $devisPro->guests_number,
                'Type d\'événement' => $devisPro->event_type,
                'Heure de début' => $devisPro->start_time ? date('H:i', strtotime($devisPro->start_time)) : '—',
                'Heure de fin' => $devisPro->end_time ? date('H:i', strtotime($devisPro->end_time)) : '—',
            ] as $label => $value)
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:py-5">
                    <dt class="text-sm font-medium text-gray-500">{{ $label }}</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>

        <!-- Détails supplémentaires -->
        <h2 class="text-lg font-medium text-gray-900 border-b pb-2 mb-4 mt-6">Détails supplémentaires</h2>
        <dl class="divide-y divide-gray-200">
            @foreach([
                'Objectif' => $devisPro->objective,
                'Service demandé' => $devisPro->service,
                'Budget' => $devisPro->budget ? number_format($devisPro->budget, 2, ',', ' ') . ' €' : '—',
                'Format' => $devisPro->format,
                'Demande spéciale' => $devisPro->special_request,
            ] as $label => $value)
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:py-5">
                    <dt class="text-sm font-medium text-gray-500">{{ $label }}</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>

        <!-- Métadonnées -->
        <h2 class="text-lg font-medium text-gray-900 border-b pb-2 mb-4 mt-6">Métadonnées</h2>
        <dl class="divide-y divide-gray-200">
            @foreach([
                'Créé le' => $devisPro->created_at->format('d/m/Y H:i'),
                'Mis à jour le' => $devisPro->updated_at ? $devisPro->updated_at->format('d/m/Y H:i') : '—',
            ] as $label => $value)
                <div class="py-4 sm:grid sm:grid-cols-3 sm:gap-4 sm:py-5">
                    <dt class="text-sm font-medium text-gray-500">{{ $label }}</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</div>
@endsection
