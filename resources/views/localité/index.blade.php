@extends('app')

@section('title', 'Nos localités')

@section('content')

<!-- 
    
-->
    <image-header 
        h1="Nos locations" 
        h2="Photobooth disponible dans toutes la france !" 
    >
    </image-header>

    <content-section 
        slogan="SoBoothParis se déplace partout"
        h1="Des grandes villes aux petit village"
        button-text="Trouvez votre ville ci-dessous"
    >
    </content-section>

    <list :localités='@json($localités)'></list>
        
@endsection
