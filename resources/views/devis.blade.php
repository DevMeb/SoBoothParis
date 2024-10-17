@extends('app')

@section('title', 'SoBoothParis - Devis')

@section('content')
    <home-devis jwt-token="{{ $jwt }}"></home-devis>
@endsection

@section('scripts')
    <script>
        window.addEventListener('borneSelectedInMenu', function(event) {
            const selectedBorne = event.detail;
            
            // Logique pour mettre à jour la bordure et le style des bornes
            document.querySelectorAll('.border-solid').forEach((el, index) => {
                if (index === selectedBorne) {
                    // Borne sélectionnée : bordure bleue, ombre et légère transformation
                    el.classList.add('border-color-blue-sky', 'shadow-lg');
                    el.classList.remove('border-white');
                    el.style.transition = "all 0.3s ease"; // Animation fluide
                } else {
                    // Borne non sélectionnée : retour à la bordure blanche et sans ombre
                    el.classList.remove('border-color-blue-sky', 'shadow-lg');
                    el.classList.add('border-white');
                }
            });
        });
    </script>
@endsection