@extends('app')

@section('title', $localité->exists ? 'Editer une localité' : 'Créer une localité')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 pt-4">
    @if ($errors->any())
        <div class="mb-4 rounded-md bg-red-50 p-4">
            <div class="flex">
                <div class="ml-3">
                    <p class="text-sm text-red-700">
                        {{ __('Une erreur est survenue. Veuillez vérifier les champs du formulaire.') }}
                    </p>
                    <ul class="mt-2 text-sm text-red-600 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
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

                    <!-- Options de téléchargement ou sélection -->
                    <div class="sm:col-span-4">
                        <fieldset>
                            <legend class="block text-sm font-medium text-gray-900">Bannière</legend>
                            <div class="mt-4 space-y-4">
                                <!-- Option Télécharger -->
                                <div class="flex items-center">
                                    <input 
                                        type="radio" 
                                        id="upload-option" 
                                        name="image_mode" 
                                        value="upload" 
                                        {{ old('image_mode', !$localité->image ? 'upload' : '') === 'upload' ? 'checked' : '' }}
                                        class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500"
                                    />
                                    <label for="upload-option" class="ml-3 block text-sm font-medium text-gray-700">
                                        Télécharger une nouvelle image
                                    </label>
                                </div>

                                <!-- Option Sélection -->
                                <div class="flex items-center">
                                    <input 
                                        type="radio" 
                                        id="select-option" 
                                        name="image_mode" 
                                        value="select" 
                                        {{ old('image_mode', $localité->image ? 'select' : '') === 'select' ? 'checked' : '' }}
                                        class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500"
                                    />
                                    <label for="select-option" class="ml-3 block text-sm font-medium text-gray-700">
                                        Choisir une image existante
                                    </label>
                                </div>
                            </div>
                        </fieldset>
                    </div>

                    <!-- Section Téléchargement -->
                    <div id="upload-section" class="sm:col-span-4" style="display: {{ old('image_mode', !$localité->image ? 'block' : 'none') }}">
                        <label for="image" class="block text-sm font-medium leading-6 text-gray-900">Télécharger une image</label>
                        <div class="mt-2">
                            <input 
                                type="file" 
                                name="image" 
                                id="image" 
                                class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-gray-300 focus:ring-2 focus:ring-indigo-600 sm:text-sm"
                            />
                        </div>
                    </div>

                    <!-- Section Sélection -->
                    <div id="select-section" class="sm:col-span-4" style="display: {{ old('image_mode', $localité->image ? 'block' : 'none') }}">
                        <select-image 
                            :images='@json($images)' 
                            :selected-image='@json($localité->image)'
                        ></select-image>
                    </div>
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

<div class="container mx-auto px-4 sm:px-6 lg:px-8 pt-4">

    @if($errors->any())
        <error-alert 
            :errors='@json($errors->all())' class="mb-4"
        ></error-alert>
    @endif

    <h2 class="text-base font-semibold leading-7 text-gray-900">@yield('title')</h2>
    
    <form 
        action="{{ route($localité->exists ? 'admin.localité.update' : 'admin.localité.store' , $localité) }}" 
        method="post" 
        enctype="multipart/form-data" 
    >
        @csrf
        @method($localité->exists ? 'put' : 'post')

        <form-localité
            :localité='@json($localité)'
            :images='@json($images)'
        >
        </form-localité>
    </form>
</div>
@endsection
