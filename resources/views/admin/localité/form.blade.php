@extends('app')

@section('title', $localité->exists ? 'Editer une localité' : 'Créer une localité')

@section('content')

<div class="mx-auto max-w-7xl sm:px-6 lg:px-8 mt-[64px] pt-4">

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
            :name='@json(old('name', $localité->name))'
            :images='@json($images)'
            :image-selected='@json($localité->image)'
        >
        </form-localité>
    </form>
</div>
@endsection
