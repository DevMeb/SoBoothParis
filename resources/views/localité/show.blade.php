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

<!--
<div class="relative">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 z-[100]">
        <img class="m-auto mt-12 mb-8 rounded-[30px] max-w-full h-auto" src="{{$localité->imagePath}}" alt="Image bannière">

        <h2 class="text-center mb-8 text-color-button text-[25px] sm:text-[35px] font-bold">{{ $localité->title1 }}</h2>

        <ul role="list" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 xl:gap-8 mb-20 relative">
            <li class="relative flex flex-col items-center">
                <div class="hover:cursor-pointer mx-auto group aspect-w-9 aspect-h-14 block w-[80%] sm:w-[80%] overflow-hidden rounded-[20px] bg-gray-100 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100 mb-8">
                    <img src="{{ asset('images/bornes/borne_1.png') }}" alt="Borne 1" class="pointer-events-none object-cover group-hover:opacity-75 w-full h-full" />
                </div>
                <button type="button" class="absolute bottom-2 left-1/2 transform -translate-x-1/2 underline rounded-full bg-white px-4 py-2.5 text-base font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">En savoir +</button>
            </li>
            <li class="relative flex flex-col items-center">
                <div class="hover:cursor-pointer mx-auto group aspect-w-9 aspect-h-14 block w-[80%] sm:w-[80%] overflow-hidden rounded-[20px] bg-gray-100 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100 mb-8">
                    <img src="{{ asset('images/bornes/borne_2.png') }}" alt="Borne 2" class="pointer-events-none object-cover group-hover:opacity-75 w-full h-full" />
                </div>
                <button type="button" class="absolute bottom-2 left-1/2 transform -translate-x-1/2 underline rounded-full bg-white px-4 py-2.5 text-base font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">En savoir +</button>
            </li>
            <li class="relative flex flex-col items-center">
                <div class="hover:cursor-pointer mx-auto group aspect-w-9 aspect-h-14 block w-[80%] sm:w-[80%] overflow-hidden rounded-[20px] bg-gray-100 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100 mb-8">
                    <img src="{{ asset('images/bornes/borne_3.png') }}" alt="Borne 3" class="pointer-events-none object-cover group-hover:opacity-75 w-full h-full" />
                </div>
                <button type="button" class="absolute bottom-2 left-1/2 transform -translate-x-1/2 underline rounded-full bg-white px-4 py-2.5 text-base font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">En savoir +</button>
            </li>
        </ul>
    </div>
-->
<!--
    <div class="bg-gradient-to-r from-color-start to-color-end pb-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 z-[100]">
            <div class="relative mb-12 flex flex-col justify-center items-center gap-8">
                <button type="button" class="mt-8 mb-8 rounded-full bg-color-button px-4 py-2 text-base font-semibold text-white shadow-sm">Faire un devis</button>

                <h2 class="text-center mb-8 text-color-button text-[25px] sm:text-[35px] font-bold">{{ $localité->title2 }}</h2>
                <div class="font-coolvetica font-bold text-center text-[17px] text-[#F2F2F2] leading-5 px-4 sm:px-8 lg:px-16">
                    <p>{{ $localité->text1 }}</p>
                    <br/>
                    <p>{{ $localité->text2 }}</p>
                    <br/>
                    <p>{{ $localité->text3 }}</p>
                    <br/>
                    <button type="button" class="mt-8 mb-8 rounded-full bg-color-button px-4 py-2 text-base font-semibold text-white shadow-sm">Estimer mon prix</button>
                </div>
            </div>

            <div class="carousel rounded-[40px] border-[5px] border-white w-full h-[50vh]">
                <div class="slides flex w-full h-full">
                    <div class="slide w-full h-full sm:aspect-w-16 sm:aspect-h-9 md:aspect-w-16 md:aspect-h-9 lg:aspect-w-16 lg:aspect-h-9">
                        <img src="{{ asset('images/caroussel/1.jpg') }}" alt="Image 1" class="object-cover w-full h-full">
                    </div>
                    <div class="slide w-full h-full sm:aspect-w-16 sm:aspect-h-9 md:aspect-w-16 md:aspect-h-9 lg:aspect-w-16 lg:aspect-h-9">
                        <img src="{{ asset('images/caroussel/2.jpg') }}" alt="Image 2" class="object-cover w-full h-full">
                    </div>
                    <div class="slide w-full h-full sm:aspect-w-16 sm:aspect-h-9 md:aspect-w-16 md:aspect-h-9 lg:aspect-w-16 lg:aspect-h-9">
                        <img src="{{ asset('images/caroussel/3.jpg') }}" alt="Image 3" class="object-cover w-full h-full">
                    </div>
                    <div class="slide w-full h-full sm:aspect-w-16 sm:aspect-h-9 md:aspect-w-16 md:aspect-h-9 lg:aspect-w-16 lg:aspect-h-9">
                        <img src="{{ asset('images/caroussel/4.jpg') }}" alt="Image 4" class="object-cover w-full h-full">
                    </div>
                    <div class="slide w-full h-full sm:aspect-w-16 sm:aspect-h-9 md:aspect-w-16 md:aspect-h-9 lg:aspect-w-16 lg:aspect-h-9">
                        <img src="{{ asset('images/caroussel/5.jpg') }}" alt="Image 5" class="object-cover w-full h-full">
                    </div>
                    <div class="slide w-full h-full sm:aspect-w-16 sm:aspect-h-9 md:aspect-w-16 md:aspect-h-9 lg:aspect-w-16 lg:aspect-h-9">
                        <img src="{{ asset('images/caroussel/6.jpg') }}" alt="Image 6" class="object-cover w-full h-full">
                    </div>
                    <div class="slide w-full h-full sm:aspect-w-16 sm:aspect-h-9 md:aspect-w-16 md:aspect-h-9 lg:aspect-w-16 lg:aspect-h-9">
                        <img src="{{ asset('images/caroussel/7.jpg') }}" alt="Image 7" class="object-cover w-full h-full">
                    </div>
                    <div class="slide w-full h-full sm:aspect-w-16 sm:aspect-h-9 md:aspect-w-16 md:aspect-h-9 lg:aspect-w-16 lg:aspect-h-9">
                        <img src="{{ asset('images/caroussel/8.jpg') }}" alt="Image 8" class="object-cover w-full h-full">
                    </div>
                    <div class="slide w-full h-full sm:aspect-w-16 sm:aspect-h-9 md:aspect-w-16 md:aspect-h-9 lg:aspect-w-16 lg:aspect-h-9">
                        <img src="{{ asset('images/caroussel/9.jpg') }}" alt="Image 9" class="object-cover w-full h-full">
                    </div>
                    <div class="slide w-full h-full sm:aspect-w-16 sm:aspect-h-9 md:aspect-w-16 md:aspect-h-9 lg:aspect-w-16 lg:aspect-h-9">
                        <img src="{{ asset('images/caroussel/12.jpg') }}" alt="Image 12" class="object-cover w-full h-full">
                    </div>
                    <div class="slide w-full h-full sm:aspect-w-16 sm:aspect-h-9 md:aspect-w-16 md:aspect-h-9 lg:aspect-w-16 lg:aspect-h-9">
                        <img src="{{ asset('images/caroussel/13.jpg') }}" alt="Image 13" class="object-cover w-full h-full">
                    </div>
                    <div class="slide w-full h-full sm:aspect-w-16 sm:aspect-h-9 md:aspect-w-16 md:aspect-h-9 lg:aspect-w-16 lg:aspect-h-9">
                        <img src="{{ asset('images/caroussel/14.jpg') }}" alt="Image 14" class="object-cover w-full h-full">
                    </div>
                    <div class="slide w-full h-full sm:aspect-w-16 sm:aspect-h-9 md:aspect-w-16 md:aspect-h-9 lg:aspect-w-16 lg:aspect-h-9">
                        <img src="{{ asset('images/caroussel/15.png') }}" alt="Image 15" class="object-cover w-full h-full">
                    </div>
                </div>
            </div>      
                                    
            <div class="previous flex justify-center gap-2 items-center relative mt-12">
                <div class="prev flex justify-center items-center w-12 h-12 rounded-full bg-gray-300 relative hover:cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-12 h-auto absolute">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </div>
                <div class="dots"></div>
                <div class="next flex justify-center items-center w-12 h-12 rounded-full bg-gray-300 relative hover:cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-12 h-auto">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </div>

            <div class="relative flex flex-col lg:flex-row mt-20 pb-12 p-6 min-h-[150px] rounded-[30px] border-4 border-white justify-center lg:justify-between items-center gap-8">
                <img class="h-32 w-auto lg:h-52" src="{{ asset('images/icones/bullseye_3d.png') }}" alt="Icone cible" />
                <div class="flex flex-col justify-center text-left gap-4 text-white flex-1">
                    <h2 class="text-[20px] lg:text-[25px] font-bold">Pourquoi choisir une borne photo pour vos événements ?</h2>
                    <p class="text-[16px] lg:text-[18px]">{{ $localité->text4 }}</p>
                </div>
                <div class="lg:absolute lg:bottom-4 lg:right-4 mt-4 lg:mt-0">
                    <button type="button" class="rounded-full bg-color-button px-6 py-3 text-base font-semibold text-white shadow-sm">Faire un devis</button>
                </div>
            </div>
        </div>
    </div>
-->
<!--
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 z-[100]">

        <ul role="list" class="h-auto mt-20 grid grid-cols-1 sm:grid-cols-2 gap-8 lg:gap-24 justify-center items-center">
            <li class="relative bg-custom-blue rounded-lg flex flex-col items-center pt-4 pb-4 p-2 gap-2 w-[90%] sm:w-[80%] lg:w-[75%] xl:w-[70%] h-[500px] mr-auto ml-auto lg:ml-auto lg:mr-0">
                <div class="group aspect-w-16 aspect-h-9 block w-full overflow-hidden rounded-lg bg-gray-100 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100 h-[82%]">
                    <img src="{{ asset('images/evenements/1.jpg') }}" alt="Your Company" class="pointer-events-none object-cover group-hover:opacity-75 w-full h-full" />
                </div>
                <h2 class="text-[25px] font-bold text-[#F2F2F2]">Évènement Corporate</h2>
                <button type="button" class="rounded-full bg-white px-4 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">En savoir +</button>
            </li>
            <li class="relative bg-custom-blue rounded-lg flex flex-col items-center pt-4 pb-4 p-2 gap-2 w-[90%] sm:w-[80%] lg:w-[75%] xl:w-[70%] h-[500px] mr-auto ml-auto lg:mr-auto lg:ml-0">
                <div class="group aspect-w-16 aspect-h-9 block w-full overflow-hidden rounded-lg bg-gray-100 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100 h-[82%]">
                    <img src="{{ asset('images/evenements/2.jpg') }}" alt="Your Company" class="pointer-events-none object-cover group-hover:opacity-75 w-full h-full" />
                </div>
                <h2 class="text-[25px] font-bold text-[#F2F2F2]">Évènement Privé</h2>
                <button type="button" class="rounded-full bg-white px-4 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">En savoir +</button>
            </li>
        </ul>

        <div class="mb-12 flex flex-col justify-center items-center gap-10 mt-12">
            <h2 class="text-center text-color-button text-[25px] sm:text-[35px] font-bold">{{ $localité->title3 }}</h2>
            <div class="text-left text-[17px] leading-6 px-4 sm:px-8 lg:px-16">
                <p>
                    So Booth Paris transforme chaque photobooth en œuvre d'art personnalisée ! Oubliez les filtres génériques et plongez dans un monde
                    où chaque photo devient un chef-d'œuvre unique. Chez nous, la personnalisation n’est pas qu’un effet de mode, c’est notre recette
                    secrète pour pimenter l'expérience ! Envie de cadres photo qui racontent une histoire, la vôtre ? Notre graphiste est à votre service,
                    prêt à transformer vos idées les plus folles en réalité. Et pour ceux qui aiment avoir l'embarras du choix, notre catalogue de designs
                    personnalisables est si vaste que même les plus indécis trouveront leur bonheur.
                </p>
            </div>
        </div>

        <div class="flex justify-center flex-wrap gap-4 md:gap-1">
            <img src="{{ asset('images/rotate/2.png') }}" alt="Image 2" class="h-48 w-auto transform -rotate-2 shadow-custom md:h-72" />
            <img src="{{ asset('images/rotate/5.jpg') }}" alt="Image 5" class="h-48 w-auto transform rotate-3 shadow-custom md:h-72" />
            <img src="{{ asset('images/rotate/3.jpg') }}" alt="Image 3" class="h-48 w-auto transform -rotate-3 shadow-custom md:h-72" />
            <img src="{{ asset('images/rotate/1.png') }}" alt="Image 1" class="h-48 w-auto transform rotate-2 shadow-custom md:h-72" />
            <img src="{{ asset('images/rotate/4.jpg') }}" alt="Image 4" class="h-48 w-auto transform -rotate-2 shadow-custom md:h-72" />
        </div>

        <div class="mt-12 mb-12 flex justify-center items-center">
            <button type="button" class="rounded-full bg-color-button px-4 py-2 text-base font-semibold text-white shadow-custom">Faire un devis</button>
        </div>

        <div class="mt-12 mb-12 flex flex-col justify-center items-center gap-10">
            <h2 class="text-center text-color-button text-[25px] sm:text-[35px] font-bold">{{ $localité->title4 }}</h2>
            <div class="text-center text-[17px] leading-6 px-4 sm:px-8 lg:px-16">
                <p>{{ $localité->text5 }}</p>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row justify-around mb-12 gap-4">
            <div class="w-full sm:w-[250px] h-[400px]">
                <video autoplay muted loop class="rounded-[25px] w-full h-full object-cover">
                    <source src="{{asset('vidéos/vidéo_3.mp4')}}" type="video/mp4">
                </video>
            </div>
            <div class="w-full sm:w-[250px] h-[400px]">
                <video autoplay muted loop class="rounded-[25px] w-full h-full object-cover">
                    <source src="{{asset('vidéos/vidéo_1.mp4')}}" type="video/mp4">
                </video>
            </div>
            <div class="w-full sm:w-[250px] h-[400px]">
                <video autoplay muted loop class="rounded-[25px] w-full h-full object-cover">
                    <source src="{{asset('vidéos/vidéo_4.mp4')}}" type="video/mp4">
                </video>
            </div>
            <div class="w-full sm:w-[250px] h-[400px]">
                <video autoplay muted loop class="rounded-[25px] w-full h-full object-cover">
                    <source src="{{asset('vidéos/vidéo_2.mp4')}}" type="video/mp4">
                </video>
            </div>
        </div>

        <div class="text-center">
            <button type="button" class="mt-12 mb-12 rounded-full bg-color-button px-4 py-2 text-base font-semibold text-white shadow-custom">Estimer mon prix</button>
        </div>
    </div>

</div>


<avis></avis>
</div>
-->
@endsection
