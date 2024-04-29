@extends('app')

@section('title', 'La localité à ' . $localité->name)

@section('content')

<div class="container mx-auto px-4 sm:px-6 lg:px-8 z-[100]">

    <img class="m-auto mt-24 mb-12 rounded-[30px]" src="{{$localité->imagePath}}" alt="Image bannière">
 
    <h2 class="text-center mb-12 text-color-button text-[25px] sm:text-[35px] font-bold">{{ $localité->title1 }}</h2>

    <ul role="list" class="grid grid-cols-[minmax(0,_0.75fr)] justify-center gap-x-4 gap-y-4 sm:grid-cols-3 sm:gap-x-6 lg:grid-cols-3 xl:gap-x-0 mb-20">
        <li class="relative">
          <div class="hover:cursor-pointer mx-auto group aspect-h-[14] aspect-w-9 block w-[80%] overflow-hidden rounded-[20px] bg-gray-100 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100">
            <img src="{{ asset('images/bornes/borne_1.png') }}" alt="Borne 1" class="pointer-events-none object-cover group-hover:opacity-75" />
          </div>
          <button type="button" class="flex justify-center absolute bottom-[-25px] left-1/2 transform -translate-x-1/2 underline rounded-full bg-white px-4 py-2.5 text-base font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">En savoir +</button>
        </li>
        <li class="relative">
            <div class="hover:cursor-pointer mx-auto group aspect-h-[14] aspect-w-9 block w-[80%] overflow-hidden rounded-[20px] bg-gray-100 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100">
              <img src="{{ asset('images/bornes/borne_2.png') }}" alt="Borne 1" class="pointer-events-none object-cover group-hover:opacity-75" />
            </div>
            <button type="button" class="flex justify-center absolute bottom-[-25px] left-1/2 transform -translate-x-1/2 absolute bottom-[-15px] underline rounded-full bg-white px-4 py-2.5 text-base font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">En savoir +</button>
        </li>
        <li class="relative">
            <div class="hover:cursor-pointer mx-auto group aspect-h-[14] aspect-w-9 block w-[80%] overflow-hidden rounded-[20px] bg-gray-100 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100">
              <img src="{{ asset('images/bornes/borne_3.png') }}" alt="Borne 1" class="pointer-events-none object-cover group-hover:opacity-75" />
            </div>
            <button type="button" class="flex justify-center absolute bottom-[-25px] left-1/2 transform -translate-x-1/2 absolute bottom-[-15px] underline rounded-full bg-white px-4 py-2.5 text-base font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">En savoir +</button>
        </li>
    </ul>

    <div class="mb-12 flex flex-col justify-center items-center gap-8">
        <button type="button" class="mt-12 mb-12 rounded-full bg-color-button px-4 py-2 text-base font-semibold text-white shadow-sm">Faire un devis</button>

        <h2 class="text-center mb-12 text-color-button text-[35px] font-bold">{{ $localité->title2 }}</h2>
        <div class="font-coolvetica font-bold text-center text-[17px] text-[#F2F2F2] leading-5 px-44">
            <p>{{ $localité->text1 }}</p>
            <br/>
            <p>{{ $localité->text2 }}</p>
            <br/>
            <p>{{ $localité->text3 }}</p>
            <br/>
            <button type="button" class="mt-12 mb-12 rounded-full bg-color-button px-4 py-2 text-base font-semibold text-white shadow-sm">Estimer mon prix</button>
        </div>
    </div>

    <div class="carousel rounded-[40px] border-[5px] border-white">
        <div class="slides">
          <div class="slide aspect-h-2 aspect-w-4"><img src="{{ asset('images/caroussel/1.jpg') }}" alt="Image 1"></div>
          <div class="slide aspect-h-2 aspect-w-4"><img src="{{ asset('images/caroussel/2.jpg') }}" alt="Image 2"></div>
          <div class="slide aspect-h-2 aspect-w-4"><img src="{{ asset('images/caroussel/3.jpg') }}" alt="Image 3"></div>
          <div class="slide aspect-h-2 aspect-w-4"><img src="{{ asset('images/caroussel/4.jpg') }}" alt="Image 3"></div>
          <div class="slide aspect-h-2 aspect-w-4"><img src="{{ asset('images/caroussel/5.jpg') }}" alt="Image 3"></div>
          <div class="slide aspect-h-2 aspect-w-4"><img src="{{ asset('images/caroussel/6.jpg') }}" alt="Image 3"></div>
          <div class="slide aspect-h-2 aspect-w-4"><img src="{{ asset('images/caroussel/7.jpg') }}" alt="Image 3"></div>
          <div class="slide aspect-h-2 aspect-w-4"><img src="{{ asset('images/caroussel/8.jpg') }}" alt="Image 3"></div>
          <div class="slide aspect-h-2 aspect-w-4"><img src="{{ asset('images/caroussel/9.jpg') }}" alt="Image 3"></div>
          <div class="slide aspect-h-2 aspect-w-4"><img src="{{ asset('images/caroussel/12.jpg') }}" alt="Image 3"></div>
          <div class="slide aspect-h-2 aspect-w-4"><img src="{{ asset('images/caroussel/13.jpg') }}" alt="Image 3"></div>
          <div class="slide aspect-h-2 aspect-w-4"><img src="{{ asset('images/caroussel/14.jpg') }}" alt="Image 3"></div>
          <div class="slide aspect-h-2 aspect-w-4"><img src="{{ asset('images/caroussel/15.png') }}" alt="Image 3"></div>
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

    <div class="relative flex mt-20 pb-12 p-6  min-h-[150px] rounded-[30px] border-4 border-white justify-center items-center gap-8">
        <img class="h-52 w-auto" src="{{ asset('images/icones/bullseye_3d.png') }}" alt="Icone cible" />
        <div class="flex flex-col justify-center text-left gap-4 text-white">
            <h2 class="text-[25px] font-bold">Pourquoi choisir une borne photo pour vos événements ?</h2>
            <p class="text-[18px]">
                {{ $localité->text4 }}
            </p>

        </div>

        <button type="button" class="mt-2 mb-2 absolute bottom-0 right-10 rounded-full bg-color-button px-4 py-2 text-base font-semibold text-white shadow-sm">Faire un devis</button>
    </div>
    

    <ul role="list" class="h-[500px] mt-40 grid grid-cols-1 sm:grid-cols-2 gap-x-2 gap-y-4 lg:grid-cols-2 xl:gap-x-32 flex justify-center align-center">
        <li class="ml-[50%] relative bg-custom-blue rounded-lg flex flex-col items-center  pt-4 pb-4 p-2 gap-2 w-[60%]">
          <div class="group aspect-h-7 aspect-w-10 block w-[95%] h-[90%] overflow-hidden rounded-lg bg-gray-100 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100">
            <img src="{{ asset('images/evenements/1.jpg') }}" alt="Your Company" class="pointer-events-none object-cover group-hover:opacity-75" />
          </div>
          <h2 class="text-[25px] font-bold text-[#F2F2F2]">Évènement Corporate</h2>
          <button type="button" class="rounded-full bg-white px-4 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">En savoir +</button>
        </li>
        <li class=" mr-[50%] relative bg-custom-blue rounded-lg flex flex-col items-center  pt-4 pb-4 p-2 gap-2 w-[60%]">
            <div class="group aspect-h-7 aspect-w-10 block w-[95%] h-[90%] overflow-hidden rounded-lg bg-gray-100 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100">
              <img src="{{ asset('images/evenements/2.jpg') }}" alt="Your Company" class="pointer-events-none object-cover group-hover:opacity-75" />
            </div>
            <h2 class="text-[25px] font-bold text-[#F2F2F2]">Évènement Privé</h2>
            <button type="button" class="rounded-full bg-white px-4 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">En savoir +</button>
          </li>
    </ul>

    <div class="mb-12 flex flex-col justify-center items-center gap-10 mt-12">
        <h2 class="text-center text-color-button text-[35px] font-bold">{{ $localité->title3 }}</h2>
        <div class="text-left text-[17px] leading-6 px-44">
            <p>
                So Booth Paris transforme chaque photobooth en œuvre d'art personnalisée ! Oubliez les filtres génériques et plongez dans un monde
                où chaque photo devient un chef-d'œuvre unique. Chez nous, la personnalisation n’est pas qu’un effet de mode, c’est notre recette
                secrète pour pimenter l'expérience ! Envie de cadres photo qui racontent une histoire, la vôtre ? Notre graphiste est à votre service,
                prêt à transformer vos idées les plus folles en réalité. Et pour ceux qui aiment avoir l'embarras du choix, notre catalogue de designs
                personnalisables est si vaste que même les plus indécis trouveront leur bonheur. 
            </p>
        </div>
    </div>

    <div class="flex justify-center flex-col md:flex-row gap-1">
        <img src="{{ asset('images/rotate/2.png') }}" alt="Image 2" class="h-72 w-auto transform -rotate-2 shadow-custom" />
        <img src="{{ asset('images/rotate/5.jpg') }}" alt="Image 5" class="h-72 w-auto transform rotate-3 shadow-custom" />
        <img src="{{ asset('images/rotate/3.jpg') }}" alt="Image 3" class="h-72 w-auto transform -rotate-3 shadow-custom" />
        <img src="{{ asset('images/rotate/1.png') }}" alt="Image 1" class="h-72 w-auto transform rotate-2 shadow-custom" />
        <img src="{{ asset('images/rotate/4.jpg') }}" alt="Image 4" class="h-72 w-auto transform -rotate-2 shadow-custom" />
    </div>

    <div class="mt-12 mb-12 flex justify-center items-center">
        <button type="button" class=" rounded-full bg-color-button px-4 py-2 text-base font-semibold text-white shadow-custom">Faire un devis</button>
    </div>

    <div class="mt-12 mb-12 flex flex-col justify-center items-center gap-10">
        <h2 class="text-center text-color-button text-[35px] font-bold">{{ $localité->title4 }}</h2>
        <div class="text-center text-[17px] leading-6 px-44">
            <p>
                {{ $localité->text5 }} 
            </p>
        </div>
    </div>

    <!-- VIDEOS -->
    <div class="flex justify-around mb-12">
        <div class="w-[250px] h-[400px]">
            <video autoplay muted loop class="rounded-[25px]">
                <source src="{{asset('vidéos/vidéo_3.mp4')}}" type="video/mp4">
            </video>
        </div>
        <div class="w-[250px] h-[400px]">
            <video autoplay muted loop class="rounded-[25px]">
                <source src="{{asset('vidéos/vidéo_1.mp4')}}" type="video/mp4">
            </video>
        </div>
        <div class="w-[250px] h-[400px]">
            <video autoplay muted loop class="rounded-[25px]">
                <source src="{{asset('vidéos/vidéo_4.mp4')}}" type="video/mp4">
            </video>
        </div>
        <div class="w-[250px] h-[400px]">
            <video autoplay muted loop class="rounded-[25px]">
                <source src="{{asset('vidéos/vidéo_2.mp4')}}" type="video/mp4">
            </video>
        </div>
        
    </div>

    <div class="text-center">
        <button type="button" class="mt-12 mb-12 rounded-full bg-color-button px-4 py-2 text-base font-semibold text-white shadow-custom">Estimer mon prix</button>
    </div>

    <avis></avis>

</div>



<div class="absolute top-[100%] h-[2400px] w-screen bg-gradient-to-r from-color-start to-color-end z-[-1]">

</div>

@endsection
