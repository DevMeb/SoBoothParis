@extends('app')

@section('title', 'Page non trouvée - SoBoothParis')

@section('content')

    {{-- Section qui prend toute la hauteur visible --}}
<section class="section_base_padding_bottom pt-2 px-0 bg-color-black lg:flex-row lg:justify-evenly">
        <div class="bg-color-blue-sky w-full flex flex-col items-center justify-center gap-4 text-center py-8">

            <h1 class="title_base font-league-spartan text-white text-3xl md:text-title_tablet lg:text-title_pc uppercase">
                Oups… cette page n’existe pas
            </h1>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 mt-4">
                <a href="{{ url('/') }}" class="button_base">
                    Revenir à l’accueil
                </a>

                <a href="{{ url()->previous() }}" class="button_base">
                    Page précédente
                </a>
            </div>

        </div>
    </section>

@endsection
