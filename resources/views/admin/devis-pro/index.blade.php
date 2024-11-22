@extends('app')

@section('title', 'Administration - Devis PRO')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 pt-4">
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900">Les devis PRO</h1>
            <p class="mt-2 text-sm text-gray-700">La liste de tous vos devis PRO.</p>
        </div>

        <!-- Search Form -->
        <form action="{{ route('admin.devis-pro.index') }}" method="GET" class="mt-4 sm:mt-0 sm:ml-4">
            <div class="flex items-center">
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Rechercher par ID" 
                    value="{{ request('search') }}"
                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-gray-300 placeholder-gray-500 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6"
                />
                <button 
                    type="submit" 
                    class="ml-2 rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500"
                >
                    Rechercher
                </button>
            </div>
        </form>
    </div>
    <div class="mt-8 flow-root">
        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead>
                        <tr>
                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                ID
                            </th>

                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                Date de création
                            </th>

                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">
                                Nom complet
                            </th>
                            
                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                Institution
                            </th>
                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                Email
                            </th>
                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                Téléphone
                            </th>
                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                Date de l'événement
                            </th>
                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                Type d'événement
                            </th>
                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                Invités
                            </th>
                            <th scope="col" class="py-3.5 px-3 text-right text-sm font-semibold text-gray-900">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($devisPro as $devis)
                            <tr>
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-0">
                                    {{ $devis->id }}
                                </td>
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-0">
                                    {{ $devis->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-0">
                                    {{ $devis->first_name }} {{ $devis->last_name }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ $devis->institution_name ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ $devis->email }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ $devis->phone }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ $devis->event_date->format('d/m/Y') }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ $devis->event_type }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ $devis->guests_number }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-right text-sm text-gray-500 font-medium flex justify-end items-center gap-1">
                                    <a href="{{ route('admin.devis-pro.show', $devis->id) }}" class="text-indigo-600 hover:text-indigo-900">
                                        Voir le détail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-4 text-center text-sm text-gray-500">
                                    Aucun devis trouvé.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <pagination :pagination='@json($devisPro)'></pagination>
</div>
@endsection
