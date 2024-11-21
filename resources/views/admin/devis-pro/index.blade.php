@extends('app')

@section('title', 'Administration')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 pt-4">
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-base font-semibold leading-6 text-gray-900">Les devis PRO</h1>
            <p class="mt-2 text-sm text-gray-700">La liste de tous vos devis PRO.</p>
        </div>
    </div>
    <div class="mt-8 flow-root">
        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead>
                        <tr>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">
                                Id
                            </th>
                            <th scope="col" class="py-3.5 px-3 text-right text-sm font-semibold text-gray-900">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($devisPro as $devis)
                            <tr>
                                <!-- ID Column -->
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-0">
                                    {{ $devis->id }}
                                </td>
                                <!-- Actions Column -->
                                <td class="whitespace-nowrap px-3 py-4 text-right text-sm text-gray-500 font-medium flex justify-end items-center gap-1">
                                    <a href="{{ route('admin.devis-pro.show', $devis->id) }}" class="text-indigo-600 hover:text-indigo-900">
                                        Voir
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="py-4 text-center text-sm text-gray-500">
                                    Aucun devis trouvé.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
