@extends('app')

@section('title', 'La localité à ' . $localité->name)

@section('content')

<div class="container mx-auto px-4 sm:px-6 lg:px-8 z-[100]">

    <img class="m-auto mt-24 mb-12 rounded-[40px]" src="{{$localité->imagePath}}">

    <h2 class="text-center mb-12 text-color-button text-[25px] sm:text-[30px] font-bold">Location Photobooth à {{ $localité->name }}</h2>

    <ul role="list" class="grid grid-cols-[minmax(0,_0.75fr)] justify-center gap-x-4 gap-y-8 sm:grid-cols-3 sm:gap-x-6 lg:grid-cols-3 xl:gap-x-8 mb-20">
        <li class="relative">
          <div class="mx-auto group aspect-h-[16] aspect-w-10 block w-[80%] overflow-hidden rounded-[40px] bg-gray-100 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100">
            <img src="{{ asset('images/bornes/borne_1.png') }}" alt="Borne 1" class="pointer-events-none object-cover group-hover:opacity-75" />
          </div>
          <button type="button" class="flex justify-center absolute bottom-[-15px] left-1/2 transform -translate-x-1/2 underline rounded-full bg-white px-4 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Découvrir</button>
        </li>
        <li class="relative">
            <div class="mx-auto group aspect-h-[16] aspect-w-10 block w-[80%] overflow-hidden rounded-[40px] bg-gray-100 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100">
              <img src="{{ asset('images/bornes/borne_2.png') }}" alt="Borne 1" class="pointer-events-none object-cover group-hover:opacity-75" />
            </div>
            <button type="button" class="flex justify-center absolute bottom-[-15px] left-1/2 transform -translate-x-1/2 absolute bottom-[-15px] underline rounded-full bg-white px-4 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Découvrir</button>
        </li>
        <li class="relative">
            <div class="mx-auto group aspect-h-[16] aspect-w-10 block w-[80%] overflow-hidden rounded-[40px] bg-gray-100 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100">
              <img src="{{ asset('images/bornes/borne_3.png') }}" alt="Borne 1" class="pointer-events-none object-cover group-hover:opacity-75" />
            </div>
            <button type="button" class="flex justify-center absolute bottom-[-15px] left-1/2 transform -translate-x-1/2 absolute bottom-[-15px] underline rounded-full bg-white px-4 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Découvrir</button>
        </li>
    </ul>

    <div class="mb-12 flex flex-col justify-center items-center gap-8">
        <button type="button" class="text-[17px] text-[#F2F2F2] rounded-full bg-color-button px-4 py-2.5 text-sm font-semibold text-white shadow-sm ring-inset ring-gray-300">Faire un devis</button>

        <h2 class="text-center mb-12 text-color-button text-[35px] font-bold">Photobooth, Photomaton, Borne à Selfies : Le Caméléon de l'Événementiel</h2>
        <div class="font-coolvetica font-bold text-center text-[17px] text-[#F2F2F2] leading-5">
            <p>
                Dans le grand carnaval des animations d'événements, où le rire est roi et la joie sa reine, se trouve une invention magique
                capable de stopper le temps (ou presque) : le photobooth. Que vous l'appeliez borne à selfies, selfie box, ou encore le bon vieux
                photomaton, une chose est sûre : nos photo box sont programmés pour capturer vos plus beaux fous rires.
            </p>
            <br/>
            <p> 
                Un mariage, un anniversaire, ou une soirée d'entreprise à {{ $localité->name }} ou dans le reste de l'Île-de-France ? Nos photomatons sont les
                invités d'honneur qui ne refusent jamais une fête. So Booth Paris débarque avec sa machine à sourires, prête à capturer les
                éclats de rire et les poses dignes d'un tapis rouge, même dans les endroits les plus inattendus. 
            </p>
            <br/>
            <p>
                Imaginez transformer une soirée classique en une épopée de fun instantané, où chaque invité devient star d'un soir grâce à
                notre photobooth. Que votre fête se déroule dans une salle de fêtes prestigieuse ou dans l'intimité d'un jardin secret en
                banlieue, notre service de location de photobooth à {{ $localité->name }} est votre billet d'or pour un divertissement premium.
            </p>
            <br/>
            <button type="button" class=" mt-12 mb-12 rounded-full bg-color-button px-4 py-2.5 text-sm font-semibold text-white shadow-sm ring-inset ring-gray-300">Estimer mon prix</button>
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

    <div class="previous flex justify-evenly items-center relative mt-12">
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

    <div class="flex mt-20 p-8 min-h-[200px] rounded-[40px] border-[5px] border-white justify-center items-center gap-16">
        <img class="h-28 w-auto" src="{{ asset('images/icones/bullseye_3d.png') }}" alt="Icone cible" />
        <div class="flex flex-col justify-center text-left gap-4 text-white">
            <h2 class="text-[25px]">Pourquoi choisir une borne photo pour vos événements ?</h2>
            <p>
                Opter pour une borne photo enrichit l'animation de votre événement à [VILLE] d'une touche
                magique, assurant une ambiance inoubliable et des souvenirs mémorables. Le stand photo devient
                rapidement le point de rassemblement favori, libérant la créativité des invités tout en capturant la joie
                et la complicité. Parfait pour tous types d'événements, il offre une expérience utilisateur simple et des
                images de haute qualité. Une borne photo, c'est la promesse d'une célébration réussie, remplie de
                spontanéité et de moments mémorables.
            </p>
        </div>
    </div>

    <ul role="list" class="mt-40 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-2 sm:gap-x-6 lg:grid-cols-repeat-2 xl:gap-x-8">
        <li class="relative bg-custom-blue rounded-lg flex flex-col justify-center items-center pt-4 pb-4 gap-4">
          <div class="group aspect-h-7 aspect-w-10 block w-[90%] overflow-hidden rounded-lg bg-gray-100 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100">
            <img src="{{ asset('images/evenements/1.jpg') }}" alt="Your Company" class="pointer-events-none object-cover group-hover:opacity-75" />
          </div>
          <h2 class="text-[25px] font-bold text-[#F2F2F2]">Évènement Corporate</h2>
          <button type="button" class="rounded-full bg-white px-4 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">En savoir +</button>
        </li>
        <li class="relative bg-custom-blue rounded-lg flex flex-col justify-center items-center pt-4 pb-4 gap-4">
            <div class="group aspect-h-7 aspect-w-10 block w-[90%] overflow-hidden rounded-lg bg-gray-100 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100">
              <img src="{{ asset('images/evenements/2.jpg') }}" alt="Your Company" class="pointer-events-none object-cover group-hover:opacity-75" />
            </div>
            <h2 class="text-[25px] font-bold text-[#F2F2F2]">Évènement Privé</h2>
            <button type="button" class="rounded-full bg-white px-4 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">En savoir +</button>
        </li>
      </ul>

    <div class="mb-12 flex flex-col justify-center items-center gap-10 mt-12">
        <h2 class="text-center text-color-button text-[35px] font-bold">L'Art de Personnaliser votre photomaton à {{ $localité->name }}</h2>
        <div class="text-center text-[17px] leading_5">
            <p>
                So Booth Paris transforme chaque photobooth en œuvre d'art personnalisée ! Oubliez les filtres génériques et plongez dans un monde
                où chaque photo devient un chef-d'œuvre unique. Chez nous, la personnalisation n’est pas qu’un effet de mode, c’est notre recette
                secrète pour pimenter l'expérience ! Envie de cadres photo qui racontent une histoire, la vôtre ? Notre graphiste est à votre service,
                prêt à transformer vos idées les plus folles en réalité. Et pour ceux qui aiment avoir l'embarras du choix, notre catalogue de designs
                personnalisables est si vaste que même les plus indécis trouveront leur bonheur. 
            </p>
        </div>
    </div>

    <div class="flex justify-center flex-col md:flex-row">
        <img src="{{ asset('images/rotate/2.png') }}" alt="Image 2" class="h-72 w-auto transform rotate-2" />
        <img src="{{ asset('images/rotate/5.jpg') }}" alt="Image 5" class="h-72 w-auto transform rotate-3" />
        <img src="{{ asset('images/rotate/3.jpg') }}" alt="Image 3" class="h-72 w-auto transform -rotate-3" />
        <img src="{{ asset('images/rotate/1.png') }}" alt="Image 1" class="h-72 w-auto transform rotate-2" />
        <img src="{{ asset('images/rotate/4.jpg') }}" alt="Image 4" class="h-72 w-auto transform -rotate-2" />
    </div>
    


    <div class="mt-12 mb-12 flex flex-col justify-center items-center gap-10">
        <h2 class="text-center text-color-button text-[35px] font-bold">360 Vidéo Booth à {{ $localité->name }} : Soyez la Star à 360°</h2>
        <div class="text-center text-[17px] leading_5">
            <p>
                À {{ $localité->name }}, le photobooth 360 réinvente l'éclat de chaque fête. Imaginez-vous au centre d'une tornade de joie, où chaque éclat de rire
                et mouvement est capté sous une pluie d'angles. Ici, pas besoin d'être un acrobate pour faire le show : notre caméra tourne autour de
                vous, faisant de chaque geste une scène digne d'un film d'action, mais avec plus de paillettes et moins d'explosions. Notre setup
                complet, doté d'une cabine géante, crée un univers où chaque vidéo est un chef-d'œuvre lumineux. Soyez prêts à devenir la star virale
                de {{ $localité->name }}, sous un ciel de LEDs, où la qualité rencontre le spectacle pour une expérience inoubliable. 
            </p>
        </div>
    </div>

    <!-- VIDEOS -->
    <div class="flex justify-around mb-12">
        <div class="w-[250px] h-[400px]">
            <video autoplay muted loop class="rounded-[40px]">
                <source src="{{asset('vidéos/vidéo_1.mp4')}}" type="video/mp4">
            </video>
        </div>
        <div class="w-[250px] h-[400px]">
            <video autoplay muted loop class="rounded-[40px]">
                <source src="{{asset('vidéos/vidéo_2.mp4')}}" type="video/mp4">
            </video>
        </div>
        <div class="w-[250px] h-[400px]">
            <video autoplay muted loop class="rounded-[40px]">
                <source src="{{asset('vidéos/vidéo_3.mp4')}}" type="video/mp4">
            </video>
        </div>
        <div class="w-[250px] h-[400px]">
            <video autoplay muted loop class="rounded-[40px]">
                <source src="{{asset('vidéos/vidéo_4.mp4')}}" type="video/mp4">
            </video>
        </div>
    </div>

    <div class="text-center">
        <button type="button" class=" mt-12 mb-12 rounded-full bg-color-button px-4 py-2.5 text-sm font-semibold text-white shadow-sm ring-inset ring-gray-300">Estimer mon prix</button>
    </div>

    <avis></avis>

    
</div>



<div class="absolute top-[100%] h-[2600px] w-screen bg-gradient-to-r from-color-start to-color-end z-[-1]">

</div>

@endsection
