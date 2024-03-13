@extends('app')

@section('title', $localité->exists ? 'Editer une localité' : 'Créer une localité')

@section('content')

<div class="container mx-auto px-4 sm:px-6 lg:px-8 mt-[64px] pt-4">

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
