@extends('app')

@section('title', 'SoBoothParis - 360 Vidéo Booth')

@section('content')
<!-- Premier fond blanc -->

<!-- Location de Photobooth-->
<section class="section_base pt-[30px]">
    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/accueil/bannieres/360/pc.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/accueil/bannieres/360/tablet.png') }}">
        
        <img src="{{ asset('images/accueil/bannieres/360/mobile.png') }}" alt="Location Photobooth bannière"/>
    </picture>

    <h1 class="title_base pt-[30px] pb-[200px] md:hidden">Photobooth 360 en Île-de-France</h1>
</section>

<!-- IDF -->
<section class="section_base_padding_bottom bg-color-dark relative md:hidden">
        <picture class="flex justify-center items-center lg:w-1/2">
            <source media="(min-width: 1440px)" srcset="{{ asset('images/accueil/idf/360/pc.png') }}">
            <source media="(min-width: 768px)" srcset="{{ asset('images/accueil/idf/360/tablet.png') }}">
            <img src="{{ asset('images/accueil/idf/360/mobile.png') }}" alt="Idf image" class="absolute top-0 -translate-y-1/2 rounded-xl border border-black"/>
        </picture>
        
        <div class="flex flex-col gap-y-7 justify-center items-start lg:w-2/3 pt-[100px]">
            <p class="p_white">
                À la recherche d'une idée brillante pour animer votre prochain
                événement en Île-de-France ou dans ses régions avoisinantes ? 
            </p>
            <p class="p_white">
                Chez So Booth Paris, nous comprenons l'importance de chaque détail. 
                C'est pourquoi nous offrons un service de location de photobooth flexible, clé en main et étendu, 
                couvrant toute l'Île-de-France et au-delà, garantissant que votre événement, grand ou petit, sera mémorable. 
            </p>
            <p class="p_white">
                Nos photobooths, faciles à utiliser et entièrement personnalisables, sont parfaits pour tous types d'occasions : mariages, anniversaires, 
                cérémonies ou bar mitzvah. 
            </p>
            <p class="p_white">
                Vous nommez l'événement, nous y ajoutons la vie !
            </p>
            <p class="p_white">
                Avec notre support client très réactif, organiser la location de votre photobooth est aussi simple que de dire "cheese".
            </p>
        </div>      
    
</section>

<!-- IDF -->
<section class="section_base_padding_bottom bg-color-dark mt-[150px] hidden md:block">
    <h2 class="title_base">Photobooth 360 en Île-de-France</h2>
    
    <div class="flex flex-col lg:flex-row justify-center items-center gap-8">
        <picture class="flex justify-center items-center lg:w-1/2">
            <source media="(min-width: 1440px)" srcset="{{ asset('images/accueil/idf/360/pc.png') }}">
            <source media="(min-width: 768px)" srcset="{{ asset('images/accueil/idf/360/tablet.png') }}">
            <img src="{{ asset('images/accueil/idf/360/mobile.png') }}" alt="Idf image" class="rounded-xl border border-black"/>
        </picture>
        
        <div class="flex flex-col gap-y-7 justify-center items-start lg:w-2/3">
            <p class="p_white">
                À la recherche d'une idée brillante pour animer votre prochain
                événement en Île-de-France ou dans ses régions avoisinantes ? 
            </p>
            <p class="p_white">
                Chez So Booth Paris, nous comprenons l'importance de chaque détail. 
                C'est pourquoi nous offrons un service de location de photobooth flexible, clé en main et étendu, 
                couvrant toute l'Île-de-France et au-delà, garantissant que votre événement, grand ou petit, sera mémorable. 
            </p>
            <p class="p_white">
                Nos photobooths, faciles à utiliser et entièrement personnalisables, sont parfaits pour tous types d'occasions : mariages, anniversaires, 
                cérémonies ou bar mitzvah. 
            </p>
            <p class="p_white">
                Vous nommez l'événement, nous y ajoutons la vie !
            </p>
            <p class="p_white">
                Avec notre support client très réactif, organiser la location de votre photobooth est aussi simple que de dire "cheese".
            </p>
        </div>      
    </div>
    
</section>

<!-- Filtre 4 étapes -->
<section class="section_base pt-0 relative">
    <h2 id="title" class="title_base absolute top-0 left-0 
                pl-10 pt-4 max-w-52
                md:pl-20 md:pt-20 md:max-w-[500px]
                lg:pl-32 lg:pt-12 lg:max-w-[600px]">
        Personnalisez le 
        <span id="animated-text" class="title_card whitespace-nowrap px-4"> 
            <span class="letter">V</span>
            <span class="letter">i</span>
            <span class="letter">d</span>
            <span class="letter">é</span>
            <span class="letter">o</span>
            <span class="letter">b</span>
            <span class="letter">o</span>
            <span class="letter">o</span>
            <span class="letter">t</span>
            <span class="letter">h</span>
        </span> 
        360
    </h2>
    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/pc/filtre.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/tablet/filtre.png') }}">
        <img src="{{ asset('images/mobile/filtre.png') }}" alt="Filtre 4 étape"/>
    </picture>
</section>

<!-- Découvrez votre solution personnalisée -->
<section class="section_base pt-0">
    <div class="flex flex-col items-center justify-center bg-color-dark text-white gap-y-6 lg:gap-y-12 border-color-blue-sky 
                    py-6 px-8 border-4 rounded-3xl lg:rounded-[2.5rem]
                    md:py-8 md:px-16
                    lg:px-2 lg:py-12 lg:border-8
                    w-full md:w-2/3">
        <h3 class="relative text-center font-sf-pro-display
                    text-xl md:text-mid_tablet lg:text-title_tablet">
            Découvrez votre solution <span class="relative inline-block">
                personnalisée
                <picture class="absolute top-1/2 right-0 transform translate-y-[-50%] translate-x-[120%]">
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/brillante/pc.png') }}">
                    <source media="(min-width: 768px)" srcset="{{ asset('images/icones/brillante/tablet.png') }}">
                    <img src="{{ asset('images/icones/brillante/mobile.png') }}" alt="Étoiles brillantes" 
                        class="w-8 h-8">
                </picture>
            </span>
        </h3>
        <a href="{{ route('devis') }}" class="button_base">Je fais ma demande</a>
    </div>


</section>

<!-- Vidéos -->
<section class="section_base_padding_bottom">
    <h2 class="title_base">360 Vidéo Booth : Soyez la Star à 360°</h2>
    <p class="p_base">
        Vous souhaitez crée une expérience unique pour votre évènement ?
        Nous vous proposons de personnalisez votre événement grâce à nos options premium :
    </p>

    <ul class="p_base list-disc">
        <li>
            Cabine LED immersive (+200 €) : Ajoutez une touche luxueuse pour
            transformer chaque instant en un véritable spectacle.
            À l’abri des regards, la cabine LED offre une lumière parfaitement maîtrisée,
            sublimant chaque visage pour un rendu vidéo digne d’un studio professionnel.
        </li>
        <li class="pt-5">
            Télévision grand format (+100 €) : Offrez à vos invités
            un moment de star en diffusant leurs vidéos directement
            sur un écran grand format. Chaque vidéo prend une nouvelle dimension,
            attirant les regards et déclenchant des éclats de rire. Un effet "wow" garanti !
        </li>
    </ul>

    <p class="p_base">
        Envie de plus ? Combinez ces options dans un pack exclusif
        et bénéficiez de tarifs avantageux tout en offrant à
        vos invités une animation mémorable et unique.
    </p>

    <div class="flex flex-col lg:flex-row jusitfy-center items-center gap-lg">
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/360/1.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/tablet/360/1.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/360/1.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/360/2.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/tablet/360/2.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/360/2.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/360/3.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/tablet/360/3.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/360/3.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/360/4.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/tablet/360/4.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/360/4.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
    
</section>

<!-- Réservez votre expérience 360° dès maintenant -->
<section class="section_base_padding_bottom py-[30px] lg:pb-[70px] bg-color-blue-sky lg:relative lg:items-start">
    <h2 class="title_base text-white">Location Videobooth : Animation à 360 degrès</h2>
    <p class="p_white lg:w-2/3">
        Faites de chaque seconde un moment inoubliable avec notre location videobooth 360. 
    </p>

    <p class="p_white lg:w-2/3">
        Pour garantir une expérience fluide et sans interruption,
        découvrez notre station de partage ultra-rapide (+100 €) :
        l’option indispensable pour éviter les temps morts. 
    </p>

    <p class="p_white lg:w-2/3">
        Vos invités récupèrent leurs vidéos en toute autonomie,
        pendant que l’animateur accueille immédiatement les prochains invités.
        Terminez les attentes interminables et les interruptions :
        tout s’enchaîne naturellement, offrant une expérience fluide et continue,
        où chaque invité profite pleinement de l’animation sans perdre une seconde.
    </p>
    
    <picture class="lg:absolute lg:right-0 lg:bottom-0 lg:h-full">
        <source media="(min-width: 1440px)" srcset="{{ asset('images/pc/360/360.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/tablet/360/360.png') }}">
        <img src="{{ asset('images/mobile/360/360.png') }}" class="lg:h-full rounded-xl border border-white" alt="360"/>
    </picture>

    <div class="flex items-center justify-evenly w-full md:w-2/3">
        <a href="{{ route('devis') }}" class="button_base bg-color-dark">En savoir +</a>
        <a href="{{ route('devis') }}" class="button_base bg-color-dark">Faire un devis</a>
    </div>
</section>

<!-- Filtre personnalisé SM & MD -->
<section class="section_base_padding_bottom grid grid-cols-1 gap-lg md:grid-cols-2 block lg:hidden">
    <picture>
        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/filtres/tablet/1.png') }}">
        <img src="{{ asset('images/cards/filtres/mobile/1.png') }}" alt="Filtre personnalisé" 
            class="mx-auto md:ml-auto md:mr-0 border-4 border-color-end rounded-3xl" 
        />
    </picture>

    <picture>
        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/filtres/tablet/2.png') }}">
        <img src="{{ asset('images/cards/filtres/mobile/2.png') }}" alt="Slowmotion" class="mx-auto md:mr-auto md:ml-0 border-4 border-color-end rounded-3xl" />
    </picture>

    <picture>
        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/filtres/tablet/3.png') }}">
        <img src="{{ asset('images/cards/filtres/mobile/3.png') }}" alt="Galerie web" class="mx-auto md:ml-auto md:mr-0 border-4 border-color-end rounded-3xl" />
    </picture>

    <picture>
        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/filtres/tablet/4.png') }}">
        <img src="{{ asset('images/cards/filtres/mobile/4.png') }}" alt="Vidéo haute définition" class="mx-auto md:mr-auto md:ml-0 border-4 border-color-end rounded-3xl" />
    </picture>

    <picture>
        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/filtres/tablet/5.png') }}">
        <img src="{{ asset('images/cards/filtres/mobile/5.png') }}" alt="Partage des vidéos" class="mx-auto md:ml-auto md:mr-0 border-4 border-color-end rounded-3xl" />
    </picture>

    <picture>
        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/filtres/tablet/6.png') }}">
        <img src="{{ asset('images/cards/filtres/mobile/6.png') }}" alt="Éclairage LED" class="mx-auto md:mr-auto md:ml-0 border-4 border-color-end rounded-3xl" />
    </picture>
</section>

<!-- Filtre personnalisé LG -->
<section class="section_base_padding_bottom pt-0 -mt-12 hidden lg:block relative z-[1]">
    <div class="flex justify-center items-center gap-x-4">
        <div class="fleche-gauche cursor-pointer">
            <img src="{{ asset('images/cards/filtres/pc/fleche_gauche.png') }}" alt="Flèche gauche">
        </div>
    
        <div class="flex space-x-4" id="carousel">
            <div id="1" class="vignette cursor-pointer">
                <img src="{{ asset('images/cards/filtres/pc/1.png') }}" alt="Filtre Personnalisé" class="border-4 border-color-end rounded-3xl">
            </div>
    
            <div id="2" class="vignette cursor-pointer">
                <img src="{{ asset('images/cards/filtres/pc/2.png') }}" alt="Slowmotion" class="border-4 border-color-end rounded-3xl">
            </div>
    
            <div id="3" class="vignette cursor-pointer">
                <img src="{{ asset('images/cards/filtres/pc/3.png') }}" alt="Galerie Web" class="border-4 border-color-end rounded-3xl">
            </div>
    
            <div id="4" class="vignette cursor-pointer">
                <img src="{{ asset('images/cards/filtres/pc/4.png') }}" alt="Partage des vidéos" class="border-4 border-color-end rounded-3xl">
            </div>
    
            <div id="5" class="vignette hidden cursor-pointer">
                <img src="{{ asset('images/cards/filtres/pc/5.png') }}" alt="Éclairage LED" class="border-4 border-color-end rounded-3xl">
            </div>
    
            <div id="6" class="vignette hidden cursor-pointer">
                <img src="{{ asset('images/cards/filtres/pc/6.png') }}" alt="Vidéo Haute Définition" class="border-4 border-color-end rounded-3xl">
            </div>
        </div>
    
        <div class="fleche-droite cursor-pointer">
            <img src="{{ asset('images/cards/filtres/pc/fleche_droite.png') }}" alt="Flèche gauche">
        </div>
    </div>
    <div class="flex justify-center items-center pt-8">
        <img src="{{ asset('images/cards/filtres/pc/main.png') }}" alt="Main">
    </div>

</section>

<picture>
    <source media="(min-width: 1440px)" srcset="{{ asset('images/vagues/bleu/haut/pc.png') }}">
    <source media="(min-width: 768px)" srcset="{{ asset('images/vagues/bleu/haut/tablet.png') }}">
    <img src="{{ asset('images/vagues/bleu/haut/mobile.png') }}" alt="Vague bleu vers le haut" class="mt-16 -mb-16 lg:-mb-36 w-full" />
</picture>

<!-- Comment louer un photobooth -->
<section class="relative section_base_padding_bottom bg-color-dark relative z-[12]">

    <div class="flex flex-col items-center justify-center lg:flex-row gap-4 md:gap-8 pb-8">
        <picture>
            <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/setting/pc.png') }}">
            <source media="(min-width: 768px)" srcset="{{ asset('images/icones/setting/tablet.png') }}">
            <img src="{{ asset('images/icones/setting/mobile.png') }}" alt="Engrenage icone" />
        </picture>
        
        <h2 class="title_base text-white uppercase font-arimo font-bold leading-7">Comment louer un photobooth 360 ?</h2>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-sm md:gap-base lg:gap-lg w-full">
        <div class="relative flex justify-center items-center">
            <!-- Image principale -->
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/etapes/pc/1.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cards/etapes/tablet/1.png') }}">
                <img src="{{ asset('images/cards/etapes/mobile/1.png') }}" alt="Étape 1" 
                     class="relative z-10" />
            </picture>
            <!-- Image de fond -->
            <picture>
                <source media="(min-width: 768px)" srcset="{{ asset('images/cards/etapes/fond/tablet/1.png') }}">
                <img src="{{ asset('images/cards/etapes/fond/mobile/1.png') }}" alt="Étape 1 fond" 
                     class="absolute bottom-0 left-0 -translate-x-1/2 lg:top-0 lg:-translate-x-full" />
            </picture>
        </div>
        
    
        <div class="relative flex justify-center items-center">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/etapes/pc/2.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cards/etapes/tablet/2.png') }}">
                <img src="{{ asset('images/cards/etapes/mobile/2.png') }}" alt="Étape 2" class="relative z-10" />
            </picture>
            <picture>
                <source media="(min-width: 768px)" srcset="{{ asset('images/cards/etapes/fond/tablet/2.png') }}">
                <img src="{{ asset('images/cards/etapes/fond/mobile/2.png') }}" alt="Étape 2 fond" 
                class="absolute 
                bottom-0 right-0 translate-x-1/2 lg:hidden" />
            </picture>
        </div>
    
        <div class="relative flex justify-center items-center">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/etapes/pc/3.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cards/etapes/tablet/3.png') }}">
                <img src="{{ asset('images/cards/etapes/mobile/3.png') }}" alt="Étape 3" class="relative z-10" />
            </picture>
            <picture>
                <source media="(min-width: 768px)" srcset="{{ asset('images/cards/etapes/fond/tablet/3.png') }}">
                <img src="{{ asset('images/cards/etapes/fond/mobile/3.png') }}" alt="Étape 3 fond" 
                class="absolute 
                bottom-0 left-0 -translate-x-1/2
                lg:hidden" />
            </picture>

            <picture>
                <source media="(min-width: 768px)" srcset="{{ asset('images/cards/etapes/fond/tablet/2.png') }}">
                <img src="{{ asset('images/cards/etapes/fond/mobile/2.png') }}" alt="Étape 2 fond" 
                class="absolute 
                bottom-0 right-0 translate-x-1/2 hidden lg:block lg:translate-x-1/2" />
            </picture>
        </div>
    
        <div class="lg:col-span-3 flex flex-col lg:flex-row justify-center items-center gap-sm md:gap-base lg:gap-lg w-full">
            <div class="relative flex justify-center lg:justify-end items-center w-full">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/etapes/pc/4.png') }}">
                    <source media="(min-width: 768px)" srcset="{{ asset('images/cards/etapes/tablet/4.png') }}">
                    <img src="{{ asset('images/cards/etapes/mobile/4.png') }}" alt="Étape 4" class="relative z-10" />
                </picture>
                <picture>
                    <source media="(min-width: 768px)" srcset="{{ asset('images/cards/etapes/fond/tablet/4.png') }}">
                    <img src="{{ asset('images/cards/etapes/fond/mobile/4.png') }}" alt="Étape 4 fond" 
                    class="absolute 
                    bottom-0 right-0 translate-x-1/3 lg:hidden" />
                </picture>
                <picture>
                    <source media="(min-width: 768px)" srcset="{{ asset('images/cards/etapes/fond/tablet/3.png') }}">
                    <img src="{{ asset('images/cards/etapes/fond/mobile/3.png') }}" alt="Étape 3 fond" 
                    class="absolute 
                    bottom-0 left-0 -translate-x-full
                    hidden lg:block" />
                </picture>

                <picture>
                    <source media="(min-width: 768px)" srcset="{{ asset('images/cards/etapes/fond/tablet/5.png') }}">
                    <img src="{{ asset('images/cards/etapes/fond/mobile/5.png') }}" alt="Étape 5 fond" 
                    class="absolute 
                    bottom-0 left-0 -translate-x-1/2 hidden lg:block lg:translate-y-full lg:-translate-x-full" />
                </picture>
            </div>
    
            <div class="relative flex justify-center lg:justify-start items-cente w-full">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/etapes/pc/5.png') }}">
                    <source media="(min-width: 768px)" srcset="{{ asset('images/cards/etapes/tablet/5.png') }}">
                    <img src="{{ asset('images/cards/etapes/mobile/5.png') }}" alt="Étape 5" class="relative z-10" />
                </picture>
                <picture>
                    <source media="(min-width: 768px)" srcset="{{ asset('images/cards/etapes/fond/tablet/5.png') }}">
                    <img src="{{ asset('images/cards/etapes/fond/mobile/5.png') }}" alt="Étape 5 fond" 
                    class="absolute 
                    bottom-0 left-0 -translate-x-1/2 lg:hidden" />
                </picture>
                <picture>
                    <source media="(min-width: 768px)" srcset="{{ asset('images/cards/etapes/fond/tablet/4.png') }}">
                    <img src="{{ asset('images/cards/etapes/fond/mobile/4.png') }}" alt="Étape 4 fond" 
                    class="absolute 
                    bottom-0 right-0 translate-x-1/2 hidden lg:block" />
                </picture>
            </div>
        </div>
    </div>

    <a href="{{ route('devis') }}" class="button_base mt-14">Je fais ma demande</a>
</section>

<picture>
    <source media="(min-width: 1440px)" srcset="{{ asset('images/vagues/bleu/bas/pc.png') }}">
    <source media="(min-width: 768px)" srcset="{{ asset('images/vagues/bleu/bas/tablet.png') }}">
    <img src="{{ asset('images/vagues/bleu/bas/mobile.png') }}" alt="Vague bleu vers le bas" class="-mt-16 lg:-mt-36 w-full relative z-[11]" />
</picture>

<avis></avis>

<!-- Slider -->
<section class="px-6 pb-20">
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
</section>

<faq :faqs="{{ json_encode([
    [
        "question" => "Peut-on ajouter des effets spéciaux comme le ralenti sur les vidéos ?",
        "answer" => "Oui, notre <strong>photobooth 360</strong> inclut des effets spéciaux comme le <strong>ralenti</strong>, 
                    qui sublime chaque mouvement pour un rendu spectaculaire. Ces effets sont intégrés 
                    directement dans les vidéos pour une expérience unique.",
    ],
    [
        "question" => "Quelle taille d'espace est nécessaire pour installer le 360 vidéobooth ?",
        "answer" => "Pour installer un <strong>360 vidéobooth</strong>, prévoyez un espace de <strong>5m x 5m minimum</strong>. 
                    Cela garantit la sécurité des invités et permet à lʼéquipement de capturer chaque angle 
                    sans contrainte.",
    ],
    [
        "question" => "Peut-on partager instantanément les vidéos via une station de partage ?",
        "answer" => "Absolument ! Grâce à notre <strong>station de partage ultra-rapide</strong>, vos invités peuvent récupérer 
                    leurs vidéos en quelques secondes via <strong>AirDrop, QR code, SMS ou email</strong>. Cela évite 
                    les temps morts et fluidifie lʼexpérience.",
    ],
    [
        "question" => "Est-il possible d'inclure des musiques personnalisées dans les vidéos capturées ?",
        "answer" => "Oui, vous pouvez personnaliser vos vidéos 360 avec une <strong>musique sur-mesure</strong>. 
                    Choisissez un extrait de 30 secondes qui reflète parfaitement lʼambiance de votre événement. 
                    Cette touche musicale apporte une dimension émotionnelle unique, rendant chaque vidéo 
                    encore plus marquante et inoubliable.",
    ],
    [
        "question" => "Offrez-vous des accessoires pour rendre les vidéos 360 encore plus amusantes ?",
        "answer" => "Oui, nous proposons une large gamme dʼ<strong>accessoires exclusifs</strong> pour le 
                    <strong>360 vidéobooth</strong>. Imaginez vos invités posant avec des <strong>lunettes stylées</strong>, des 
                    <strong>chapeaux déjantés</strong>, ou encore des objets iconiques comme le <strong>bouclier de Captain America</strong> 
                    ou le <strong>marteau de Thor</strong>. Ces accessoires amusants et originaux transforment chaque vidéo en 
                    un moment unique et mémorable !",
    ],
]) }}"></faq>

<picture>
    <source media="(min-width: 1440px)" srcset="{{ asset('images/vagues/noir/pc.png') }}">
    <source media="(min-width: 768px)" srcset="{{ asset('images/vagues/noir/tablet.png') }}">
    <img src="{{ asset('images/vagues/noir/mobile.png') }}" alt="Vague noir vers le haut" class="-mb-16 lg:-mb-36 w-full" />
</picture>

<!-- Repartez avec des souvenirs -->
<section class="section_base_padding_bottom pt-2 px-0 bg-color-black lg:flex-row lg:justify-evenly">
    <h2 class="title_base text-white">Repartez avec des souvenirs. <br> C’est à vous de choisir <br> maintenant.</h2>
    <a href="{{ route('devis') }}" class="button_rainbow max-w-full relative">
        <picture>
            <source media="(min-width: 768px)" srcset="{{ asset('images/icones/magiciens/last/pc.png') }}">
            <source media="(min-width: 768px)" srcset="{{ asset('images/icones/magiciens/last/tablet.png') }}">
            <img src="{{ asset('images/icones/magiciens/mobile.png') }}" alt="Icone magicien" class="absolute top-1/3 left-1/5 transform -translate-x-full -translate-y-full"/>
        </picture>
        Faire un devis gratuitement
    </a>
</section>
@endsection