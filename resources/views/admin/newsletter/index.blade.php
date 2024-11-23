@extends('app')

@section('title', 'Administration - Newsletter')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 pt-4">
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900">Emails Newsletter</h1>
            <p class="mt-2 text-sm text-gray-700">La liste de tous les emails inscrits à la newsletter.</p>
        </div>

        <!-- Search and Filter Form -->
        <form action="{{ route('admin.newsletter.index') }}" method="GET" class="mt-4 sm:mt-0 sm:ml-4 flex gap-2">
            <!-- Search Field -->
            <input 
                type="text" 
                name="search" 
                placeholder="Rechercher par email" 
                value="{{ request('search') }}" 
                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-gray-300 placeholder-gray-500 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6"
            />
            
            <!-- Filter Dropdown -->
            <select 
                name="filter" 
                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-gray-300 placeholder-gray-500 focus:ring-2 focus:ring-indigo-600 sm:text-sm sm:leading-6"
            >
                <option value="">Tous</option>
                <option value="active" {{ request('filter') === 'active' ? 'selected' : '' }}>Inscrits</option>
                <option value="inactive" {{ request('filter') === 'inactive' ? 'selected' : '' }}>Désinscrits</option>
            </select>
            
            <!-- Submit Button -->
            <button 
                type="submit" 
                class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500"
            >
                Filtrer
            </button>
        </form>


        <!-- Export Button -->
        <a 
            href="{{ route('admin.newsletter.export', request()->query()) }}" 
            class="mt-4 sm:mt-0 sm:ml-4 rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500"
        >
            Exporter en CSV
        </a>
    </div>

    <div class="mt-8 flow-root">
        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead>
                        <tr>
                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                Email
                            </th>
                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                Recevoir Newsletter
                            </th>
                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                Date d'inscription
                            </th>
                            <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                Date de désinscription
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($newsletters as $newsletter)
                            <tr>
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-0">
                                    {{ $newsletter->email }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ $newsletter->is_active ? 'Oui' : 'Non' }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ $newsletter->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ $newsletter->unsubscribed_at ? $newsletter->unsubscribed_at->format('d/m/Y H:i') : '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-sm text-gray-500">
                                    Aucun email trouvé.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <pagination :pagination='@json($newsletters)'></pagination>
</div>
@endsection
