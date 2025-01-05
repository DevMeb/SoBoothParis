@extends('app')

@section('title', 'La localité à ' . $localité->name)

@section('content')

<section class="section_base_padding_bottom">
    <img
        class="rounded-xl"
        src="{{ Storage::url($localité->image) }}"
        alt="Location Photobooth"
    />
</section>

<section class="section_base bg-color-dark z-[12]">
    <h2 class="title_base leading-7">{{ $localité->title1 }}</h2>

    <div class="flex flex-col lg:flex-row gap-20">
        <div class="flex flex-col">
            <div class="relative w-full h-auto">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/bornes/base/pc/1.png') }}">
                    <source media="(min-width: 820px)" srcset="{{ asset('images/cards/bornes/base/tablet/1.png') }}">
                    <img src="{{ asset('images/cards/bornes/base/mobile/1.png') }}" alt="Photobooth">
                </picture>
                <button class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1/2 bg-white text-black button_base z-10 whitespace-nowrap">
                    En savoir +
                </button>
            </div>
        </div>
    
        <div class="flex flex-col">
            <div class="relative w-full h-auto">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/bornes/base/pc/2.png') }}">
                    <source media="(min-width: 820px)" srcset="{{ asset('images/cards/bornes/base/tablet/2.png') }}">
                    <img src="{{ asset('images/cards/bornes/base/mobile/2.png') }}" alt="Mirroir magique">
                </picture>
                <button class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1/2 bg-white text-black button_base z-10 whitespace-nowrap">
                    En savoir +
                </button>
            </div>
        </div>
    
        <div class="flex flex-col">
            <div class="relative w-full h-auto">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/bornes/base/pc/3.png') }}">
                    <source media="(min-width: 820px)" srcset="{{ asset('images/cards/bornes/base/tablet/3.png') }}">
                    <img src="{{ asset('images/cards/bornes/base/mobile/3.png') }}" alt="360 vidéo booth">
                </picture>
                <button class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1/2 bg-white text-black button_base z-10 whitespace-nowrap">
                    En savoir +
                </button>
            </div>
        </div>
    </div>

    <button class="button_base lg:mt-10">Faire un devis</button>
</section>

<section class="section_base bg-color-dark relative z-[12]">
    <h2 class="title_base">{{ $localité->title2 }}</h2>
    <!-- <dynamic-title title="Location Photobooth"></dynamic-title> -->
    <p class="p_white">{{ $localité->text1 }}</p>
    <p class="p_white">{{ $localité->text2 }}</p>
    <p class="p_white">{{ $localité->text3 }}</p>

    <button class="button_base">Estimer mon prix</button>

    <div class="slider-container slider-1">
        <div class="slider">
            <img src="{{ asset('images/caroussel/1.jpg') }}" alt="Image 1" class="">
            <img src="{{ asset('images/caroussel/2.jpg') }}" alt="Image 2" class="">
            <img src="{{ asset('images/caroussel/3.jpg') }}" alt="Image 3" class="">
            <img src="{{ asset('images/caroussel/4.jpg') }}" alt="Image 4" class="">
            <img src="{{ asset('images/caroussel/5.jpg') }}" alt="Image 5" class="">
            <img src="{{ asset('images/caroussel/6.jpg') }}" alt="Image 6" class="">
            <img src="{{ asset('images/caroussel/7.jpg') }}" alt="Image 7" class="">
            <img src="{{ asset('images/caroussel/8.jpg') }}" alt="Image 8" class="">
            <img src="{{ asset('images/caroussel/9.jpg') }}" alt="Image 9" class="">
            <img src="{{ asset('images/caroussel/12.jpg') }}" alt="Image 10" class="">
            <img src="{{ asset('images/caroussel/13.jpg') }}" alt="Image 11" class="">
            <img src="{{ asset('images/caroussel/14.jpg') }}" alt="Image 12" class="">
            <img src="{{ asset('images/caroussel/15.png') }}" alt="Image 13" class="">
            <img src="{{ asset('images/caroussel/1.jpg') }}" alt="Image 1" class="">
        </div>
    </div>

    <div class="flex flex-col items-center justify-center p-sm md:p-md gap-y-sm md:gap-y-base lg:gap-y-pc border-4 border-white rounded-3xl">
        
        <div class="flex flex-col items-center jusitfy-center lg:flex-row lg:flex-row-reverse">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/confetis/pc.png') }}">
                <source media="(min-width: 820px)" srcset="{{ asset('images/icones/confetis/tablet.png') }}">
                <img src="{{ asset('images/icones/confetis/mobile.png') }}" alt="Confettis icone" />
            </picture>
            
            <h2 class="title_base text-white lg:max-w-[600px]">Pourquoi choisir une borne photo pour vos événements ?</h2> 
        </div>
        
        
        <p class="p_white">
            {{ $localité->text4 }}
        </p>

        <button class="button_base my-12 md:my-8">Faire un devis</button>
    </div>
</section>

<picture>
    <source media="(min-width: 1440px)" srcset="{{ asset('images/vagues/bleu/bas/pc.png') }}">
    <source media="(min-width: 820px)" srcset="{{ asset('images/vagues/bleu/bas/tablet.png') }}">
    <img src="{{ asset('images/vagues/bleu/bas/mobile.png') }}" alt="Vague bleu vers le bas" class="-mt-16 lg:-mt-36 w-full relative z-[11]" />
</picture>

<section class="section_base">
    <div class="grid grid-cols-1 gap-12 lg:gap-xl md:grid-cols-2">
        <div class="flex flex-col items-center bg-custom-blue rounded-md p-4 gap-y-2">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/evenements/pc/1.png') }}">
                <source media="(min-width: 820px)" srcset="{{ asset('images/evenements/tablet/1.png') }}">
                <img src="{{ asset('images/evenements/mobile/1.png') }}" alt="Photobooth mariage" />
            </picture>
            <h3 class="title_base text-white text-xl">Photobooth Mariage</h3>
            <button class="button_base font-arimo text-xs font-normal text-black bg-white">En savoir +</button>
        </div>
        <div class="flex flex-col items-center bg-custom-blue rounded-md p-4 gap-y-2">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/evenements/pc/2.png') }}">
                <source media="(min-width: 820px)" srcset="{{ asset('images/evenements/tablet/2.png') }}">
                <img src="{{ asset('images/evenements/mobile/2.png') }}" alt="Photobooth anniversaire" />
            </picture>
            <h3 class="title_base text-white text-xl">Photobooth Anniversaire</h3>
            <button class="button_base font-arimo text-xs font-normal text-black bg-white">En savoir +</button>
        </div>
    </div>
    
</section>

<section class="section_base">
    <h2 class="title_base">{{ $localité->title3 }}</h2>
    <p class="p_base">
        So Booth Paris transforme chaque photobooth en œuvre d'art personnalisée ! Oubliez les filtres génériques et plongez dans un monde
        où chaque photo devient un chef-d'œuvre unique. Chez nous, la personnalisation n’est pas qu’un effet de mode, c’est notre recette
        secrète pour pimenter l'expérience ! Envie de cadres photo qui racontent une histoire, la vôtre ? Notre graphiste est à votre service,
        prêt à transformer vos idées les plus folles en réalité. Et pour ceux qui aiment avoir l'embarras du choix, notre catalogue de designs
        personnalisables est si vaste que même les plus indécis trouveront leur bonheur.
    </p>

    <div class="flex justify-center flex-wrap gap-4 md:gap-1">
        <img src="{{ asset('images/rotate/2.png') }}" alt="Image 2" class="h-48 w-auto transform -rotate-2 shadow-custom md:h-72" />
        <img src="{{ asset('images/rotate/5.jpg') }}" alt="Image 5" class="h-48 w-auto transform rotate-3 shadow-custom md:h-72" />
        <img src="{{ asset('images/rotate/3.jpg') }}" alt="Image 3" class="h-48 w-auto transform -rotate-3 shadow-custom md:h-72" />
        <img src="{{ asset('images/rotate/1.png') }}" alt="Image 1" class="h-48 w-auto transform rotate-2 shadow-custom md:h-72" />
        <img src="{{ asset('images/rotate/4.jpg') }}" alt="Image 4" class="h-48 w-auto transform -rotate-2 shadow-custom md:h-72" />
    </div>

    <button class="button_base">Faire un devis</button>

</section>

<!-- Vidéos -->
<section class="section_base">
    <h2 class="title_base">{{ $localité->title4 }}</h2>
    <p class="p_base">
        {{ $localité->text5 }}
    </p>

    <div class="flex flex-col lg:flex-row jusitfy-center items-center gap-lg">
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/1.mp4') }}" type="video/mp4">
            <source media="(min-width: 820px)" src="{{ asset('videos/tablet/1.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/1.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/2.mp4') }}" type="video/mp4">
            <source media="(min-width: 820px)" src="{{ asset('videos/tablet/2.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/2.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/3.mp4') }}" type="video/mp4">
            <source media="(min-width: 820px)" src="{{ asset('videos/tablet/3.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/3.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/4.mp4') }}" type="video/mp4">
            <source media="(min-width: 820px)" src="{{ asset('videos/tablet/4.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/4.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
    
</section>

<avis></avis>

@endsection
