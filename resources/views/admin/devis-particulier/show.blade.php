@extends('app')

@section('title', "Détails du devis particulier #{$devisParticulier->id}")

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-4">
    <!-- Header Section -->
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900">Détail du devis particulier</h1>
            <p class="mt-2 text-sm text-gray-700">Informations complètes pour le devis particulier #{{ $devisParticulier->id }}</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <a href="{{ route('admin.devis-particulier.index') }}" 
               class="block rounded-md bg-gray-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-gray-500">
                Retour à la liste
            </a>
        </div>
    </div>

    <!-- Details Section -->
    <div class="mt-6 space-y-8">
        <!-- Informations personnelles -->
        <div class="border-t border-gray-200 pt-4">
            <h2 class="text-lg font-semibold text-gray-900">Informations personnelles</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 mt-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Nom complet</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $devisParticulier->first_name }} {{ $devisParticulier->last_name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $devisParticulier->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Téléphone</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $devisParticulier->phone }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Date de création</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $devisParticulier->created_at->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>
        </div>

        <!-- Détails de l'événement -->
        <div class="border-t border-gray-200 pt-4">
            <h2 class="text-lg font-semibold text-gray-900">Détails de l'événement</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 mt-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Date de l'événement</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $devisParticulier->event_date ? \Carbon\Carbon::parse($devisParticulier->event_date)->format('d/m/Y') : '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Lieu</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $devisParticulier->event_location ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Type d'événement</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $devisParticulier->event_type ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Nombre d'invités</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $devisParticulier->guests_number ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Objectif</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $devisParticulier->objective ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Demande spéciale</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $devisParticulier->special_request ?? '—' }}</dd>
                </div>
            </dl>
        </div>

        <!-- Adresse -->
        <div class="border-t border-gray-200 pt-4">
            <h2 class="text-lg font-semibold text-gray-900">Adresse</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 mt-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Adresse</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $devisParticulier->address ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Ville</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $devisParticulier->city ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Code postal</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $devisParticulier->postal_code ?? '—' }}</dd>
                </div>
            </dl>
        </div>

        <!-- Panier -->
        <div class="border-t border-gray-200 pt-4">
            <h2 class="text-lg font-semibold text-gray-900">Détail du panier</h2>
            @foreach ($devisParticulier->cart as $index => $item)
                <div class="mb-6 border p-4 rounded-md bg-gray-50">
                    <h3 class="text-md font-medium text-gray-800 mb-2">Borne : {{ $item['borne']['name'] }}</h3>
                    <p><strong>Formule :</strong> {{ $item['formule']['name'] }} ({{ number_format($item['formule']['price'], 2, ',', ' ') }} €)</p>
                    
                    <!-- Packs -->
                    @if (!empty($item['packs']))
                        <p><strong>Packs :</strong></p>
                        <ul class="list-disc pl-5">
                            @foreach ($item['packs'] as $pack)
                                <li>{{ $pack['name'] }} ({{ number_format($pack['price'], 2, ',', ' ') }} €)</li>
                            @endforeach
                        </ul>
                    @else
                        <p><strong>Packs :</strong> Aucun pack ajouté.</p>
                    @endif

                    <!-- Options -->
                    @if (!empty($item['options']))
                        <p><strong>Options :</strong></p>
                        <ul class="list-disc pl-5">
                            @foreach ($item['options'] as $option)
                                <li>{{ $option['name'] }} ({{ number_format($option['price'], 2, ',', ' ') }} €)</li>
                            @endforeach
                        </ul>
                    @else
                        <p><strong>Options :</strong> Aucune option ajoutée.</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
