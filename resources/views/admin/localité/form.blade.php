@extends('app')

@section('title', $localité->exists ? 'Editer une localité' : 'Créer une localité')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-4">
    @if ($errors->any())
        <error-alert :errors='@json($errors->all())'></error-alert>
    @endif

    <h2 class="text-base font-semibold leading-7 text-gray-900">@yield('title')</h2>

    <form 
        action="{{ route($localité->exists ? 'admin.localité.update' : 'admin.localité.store', $localité) }}" 
        method="POST" 
        enctype="multipart/form-data"
    >
        @csrf
        @method($localité->exists ? 'PUT' : 'POST')

        <div class="space-y-12">
            <div class="border-b border-gray-900/10 pb-12">
                <p class="mt-1 text-sm leading-6 text-gray-600">Ces informations seront visibles pour les utilisateurs.</p>
                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">

                    <!-- Champ Nom -->
                    <div class="sm:col-span-4">
                        <label for="name" class="block text-sm font-medium text-gray-900">Nom</label>
                        <div class="mt-2">
                            <input 
                                type="text" 
                                name="name" 
                                id="name" 
                                value="{{ old('name', $localité->name) }}" 
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-indigo-600 sm:text-sm"
                            />
                        </div>
                    </div>

                    <!-- Section Téléchargement par défaut -->
                    <div id="upload-section" class="sm:col-span-4" style="{{ $localité->image ? 'display: none;' : 'display: block;' }}">
                        <label for="image" class="block text-sm font-medium leading-6 text-gray-900">Télécharger une image</label>
                        <div class="mt-2">
                            <input 
                                type="file" 
                                name="image" 
                                id="image" 
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm"
                            />
                        </div>
                        @if(!empty($images))
                            <div class="mt-4">
                                <button 
                                    type="button" 
                                    id="switch-to-select" 
                                    class="text-indigo-600 hover:text-indigo-900 text-sm font-medium"
                                >
                                    Choisir une image existante
                                </button>
                            </div>
                        @endif
                    </div>

                    <!-- Section Sélection masquée par défaut -->
                    <div id="select-section" class="sm:col-span-4" style="{{ $localité->image ? 'display: block;' : 'display: none;' }}">
                        <select-image 
                            :images='@json($images)' 
                            :selected-image='@json($localité->image)'
                        ></select-image>
                        <div class="mt-4">
                            <button 
                                type="button" 
                                id="switch-to-upload" 
                                class="text-indigo-600 hover:text-indigo-900 text-sm font-medium"
                            >
                                Télécharger une nouvelle image
                            </button>
                        </div>
                    </div>


                    <!-- Champs dynamiques (titre, texte, etc.) -->
                    @foreach (['title1', 'text1', 'title2', 'text2', 'title3', 'text3', 'title4', 'text4', 'text5'] as $field)
                        <div class="sm:col-span-4">
                            <label for="{{ $field }}" class="block text-sm font-medium text-gray-900">
                                {{ ucfirst(str_replace('_', ' ', $field)) }}
                            </label>
                            <div class="mt-2">
                                <textarea 
                                    name="{{ $field }}" 
                                    id="{{ $field }}" 
                                    rows="4" 
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm"
                                >{{ old($field, $localité->$field) }}</textarea>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>

        <!-- Boutons -->
        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="{{ route('admin.localité.index') }}" class="text-sm font-semibold text-gray-900">Annuler</a>
            <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:ring-2 focus:ring-indigo-600">
                Sauvegarder
            </button>
        </div>
    </form>
</div>
@endsection