@extends('app')

@section('title', 'Administration')

@section('content')

<div class="px-4 sm:px-6 lg:px-8 py-4">
    <!-- Alert Message -->
    @if (session('success'))
        <success-alert message="{{ session('success') }}"></success-alert>
    @endif

    <!-- Header Section -->
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900">Les localités</h1>
            <p class="mt-2 text-sm text-gray-700">La liste de toutes vos localités avec leur nom et image bannière.</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <a href="{{ route('admin.localité.create') }}"
                class="block rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                Ajouter localité
            </a>
        </div>
    </div>

    <!-- Table Section -->
    <div class="mt-8 flow-root">
        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead>
                        <tr>
                            <th scope="col"
                                class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Nom</th>
                            <th scope="col"
                                class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">
                                Image Bannière
                            </th>
                            <th scope="col"
                                class="py-3.5 px-3 text-right text-sm font-semibold text-gray-900">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($localités as $localité)
                            <tr>
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-0">
                                    {{ $localité->name }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    @if ($localité->imageUrl)
                                    <img class="h-16 w-auto" src="{{ $localité->imageUrl }}" alt="Image de la localité {{ $localité->name }}" />
                                    @else
                                        <span class="text-gray-500">Aucune image</span>
                                    @endif
                                </td>
                                <td
                                    class="whitespace-nowrap px-3 py-4 text-right text-sm text-gray-500 font-medium flex justify-end items-center gap-1">
                                    <a href="{{ route('admin.localité.edit', $localité->id) }}"
                                        class="text-indigo-600 hover:text-indigo-900">Modifier</a>
                                    |
                                    <form action="{{ route('admin.localité.destroy', $localité->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer la localité {{ $localité->name }} ? Cette action est irréversible.')">
                                            Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-4 text-center text-sm text-gray-500">
                                    Aucune donnée créée !
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $localités->links() }}
    </div>
</div>
@endsection
