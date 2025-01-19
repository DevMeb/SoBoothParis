@extends('app')

@section('title', 'SoBoothParis - Photobooth Anniversaire')

@section('content')
<!-- Premier fond blanc -->

<!-- Location de Photobooth-->
<section class="section_base pt-[30px]">
    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/accueil/bannieres/anniversaire/pc.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/accueil/bannieres/anniversaire/tablet.png') }}">
        
        <img src="{{ asset('images/accueil/bannieres/anniversaire/mobile.png') }}" alt="Location Photobooth bannière"/>
    </picture>
</section>

<section class="section_base">

    <h1 class="title_base">Photobooth Anniversaire</h1>
    <!-- <dynamic-title title="Location Photobooth"></dynamic-title> -->
    <p class="p_base">
        Vous rêvez d'un anniversaire qui fait parler de lui ?
        Préparez-vous à immortaliser chaque éclat de rire !
        Votre photobooth anniversaire transforme chaque fête en une expérience unique,
        où chaque cliché devient un souvenir inoubliable. 
    </p>
    <p class="p_base">
        Imaginez des photos instantanées avec vos proches,
        agrémentées de cadres photobooth personnalisés et 
        d'accessoires fun qui feront même sourire l'oncle grincheux !
    </p>
    <p class="p_base">
        Que vous organisiez une fête surprise,
        un anniversaire rondement planifié ou même une soirée improvisée,
        nos animations interactives feront mouche à tous les coups. 
    </p>
    <p class="p_base">
        Oubliez les photos figées : plongez dans un univers d’animations d’anniversaire où le fun est sans limites,
        mais pas le budget ! Ici, chaque instant capturé devient une perle rare sans faire pleurer votre portefeuille.
    </p>
    <p class="p_base">
        Prêt à transformer vos souvenirs en éclats de rire partagés ? Faites un devis et créez des moments magiques !
    </p>
</section>

<!-- Catalogue de Bornes Photo : Des options pour chaque occasion ! -->
<section class="section_base_padding_bottom gap-y-14">
    <h2 class="title_base leading-7 md:leading-0">Location photomaton pour un Anniversaire</h2>

    <div class="flex flex-col gap-20 lg:flex-row mt-4 lg:mt-8">
        <div class="flex flex-col gap-y-6">
            <div class="relative">
                <a href="{{ route('photobooth') }}">
                    <picture>
                        <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/bornes/blue/pc/1.png') }}">
                        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/bornes/blue/tablet/1.png') }}">
                        <img src="{{ asset('images/cards/bornes/blue/mobile/1.png') }}" alt="Photobooth" class="shadow_bottom">
                    </picture>
                </a>
                
                <div class="
                    absolute top-0 left-1/2 right-0 -translate-x-1/2 -translate-y-1/2
                    flex items-center justify-center
                    border-4 md:border-8
                    border-color-blue-sky rounded-3xl font-arimo font-bold bg-white
                    md:text-icone_tablet
                    w-3/4
                    pr-2 md:px-0
                ">
                    <picture>
                        <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/recommandation/pc.png') }}">
                        <source media="(min-width: 768px)" srcset="{{ asset('images/icones/recommandation/tablet.png') }}">
                        <img src="{{ asset('images/icones/recommandation/mobile.png') }}" alt="Recommandé" />
                    </picture>
                    Recommandé
                </div>
            </div>
            <div class="div_card_button">
                <a href="{{ route('photobooth') }}" class="card_button shadow-[0px_10px_15px_0px_rgba(0,_0,_0,_0.8)]">
                    Voir la borne >
                </a>
            </div>
        </div>
        
        <div class="flex flex-col gap-y-6">
            <a href="{{ route('miroir') }}">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/bornes/blue/pc/2.png') }}">
                    <source media="(min-width: 768px)" srcset="{{ asset('images/cards/bornes/blue/tablet/2.png') }}">
                    <img src="{{ asset('images/cards/bornes/blue/mobile/2.png') }}" alt="Mirroir Magique" class="shadow_bottom">
                </picture>
            </a>                
            <div class="div_card_button">
                <a href="{{ route('miroir') }}" class="card_button shadow-[0px_10px_15px_0px_rgba(0,_0,_0,_0.8)]">
                    Voir la borne >
                </a>
            </div>
        </div>

        <div class="flex flex-col gap-y-6">
            <a href="{{ route('360') }}">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/bornes/blue/pc/3.png') }}">
                    <source media="(min-width: 768px)" srcset="{{ asset('images/cards/bornes/blue/tablet/3.png') }}">
                    <img src="{{ asset('images/cards/bornes/blue/mobile/3.png') }}" alt="360 Vidéo Booth" class="shadow_bottom">
                </picture>
            </a>           
            <div class="div_card_button">
                <a href="{{ route('360') }}" class="card_button shadow-[0px_10px_15px_0px_rgba(0,_0,_0,_0.8)]">
                    Voir la borne >
                </a>
            </div>
        </div>
    </div>
    
</section>

<!-- IDF -->
<section class="section_base bg-color-dark py-[30px]">
    <h2 class="title_base">Photomaton Anniversaire à prix abordable</h2>
    
    <div class="flex flex-col lg:flex-row justify-center items-center gap-8">
        <picture class="flex justify-center items-center lg:w-1/2">
            <source media="(min-width: 1440px)" srcset="{{ asset('images/accueil/idf/anniversaire/pc.png') }}">
            <source media="(min-width: 768px)" srcset="{{ asset('images/accueil/idf/anniversaire/tablet.png') }}">
            <img src="{{ asset('images/accueil/idf/anniversaire/mobile.png') }}" alt="Idf image" class="rounded-xl"/>
        </picture>
        
        <div class="flex flex-col gap-y-7 justify-center items-start lg:w-2/3">
            <p class="p_white">
                Vous voulez organiser un anniversaire dont tout le monde se souviendra (même après quelques coupes de champagne) ? 
            </p>
            <p class="p_white">
                Ne cherchez plus ! Avec notre photomaton anniversaire, 
                vos invités seront trop occupés à poser, grimacer et éclater de rire pour vérifier leur téléphone. 
            </p>
            <p class="p_white">
                Imaginez : des photos instantanées, des accessoires photobooth loufoques,
                et des cadres photo personnalisés pour immortaliser ces moments où même Mamie se lâche.
                Basé en Île-de-France, on débarque avec notre borne 
                photobooth comme des ninjas : installation rapide, zéro stress, et des souvenirs garantis sans flou artistique !

            </p>
            <p class="p_white">
                Alors, prêt à transformer votre salon en studio photo digne des paparazzis ?
                Faites un devis dès maintenant et laissez-nous vous prouver que la fête ne fait que commencer !
            </p>
        </div>      
    </div>
    
</section>

<!-- Cadres photos NEW -->
<section class="section_base gap-y-sm">
    <h2 class="font-sf-pro-display text-center text-title_mobile md:text-title_tablet lg:text-title_pc text-color-blue-sky">
        Cadre photobooth Anniversaire
        <span id="animated-varied" class="title_card px-4 whitespace-nowrap">
            <span class="letter">p</span>
            <span class="letter">e</span>
            <span class="letter">r</span>
            <span class="letter">s</span>
            <span class="letter">o</span>
            <span class="letter">n</span>
            <span class="letter">n</span>
            <span class="letter">a</span>
            <span class="letter">l</span>
            <span class="letter">i</span>
            <span class="letter">s</span>
            <span class="letter">é</span>
        </span>
    </h2>
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-lg">
        <div class="flex justify-center items-center">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/anniversaire/1.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/anniversaire/1.png') }}">
                <img src="{{ asset('images/cadres/mobile/anniversaire/1.png') }}" alt="Cadre 1" class="shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)]"/>
            </picture>
        </div>
        
        <div class="flex flex-col justify-center lg:justify-between items-center gap-lg">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/anniversaire/2.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/anniversaire/2.png') }}">
                <img src="{{ asset('images/cadres/mobile/anniversaire/2.png') }}" alt="Cadre 2" class="shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)]"/>
            </picture>
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/anniversaire/3.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/anniversaire/3.png') }}">
                <img src="{{ asset('images/cadres/mobile/anniversaire/3.png') }}" alt="Cadre 3" class="shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)]"/>
            </picture>
        </div>
        
        <div class="flex justify-center items-center">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/anniversaire/4.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/anniversaire/4.png') }}">
                <img src="{{ asset('images/cadres/mobile/anniversaire/4.png') }}" alt="Cadre 4" class="shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)]"/>
            </picture>
        </div>
        
        <div class="flex justify-center items-center">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/anniversaire/5.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/anniversaire/5.png') }}">
                <img src="{{ asset('images/cadres/mobile/anniversaire/5.png') }}" alt="Cadre 5" class="shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)]"/>
            </picture>
        </div>
    </div>  

    <a href="{{ route('devis') }}" class="button_base mt-16">Estimer mon prix</a>
</section>

<!-- L'art de personnaliser votre photomaton -->
<section class="section_base">
    <h2 class="title_base">Louer un Photomaton pour Anniversaire</h2>
    <div class="flex flex-col lg:flex-row justify-center items-center gap-10">
        <div class="flex pb-16 lg:pb-0">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/anniversaire/8.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/anniversaire/8.png') }}">
                <img src="{{ asset('images/cadres/mobile/anniversaire/8.png') }}" alt="Cadre 8" class="relative shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)] translate-y-16 -rotate-[8deg] z-20"/>
            </picture>
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/anniversaire/7.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/anniversaire/7.png') }}">
                <img src="{{ asset('images/cadres/mobile/anniversaire/7.png') }}" alt="Cadre 7" class="relative shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)] translate-y-8 -rotate-[4deg] z-10"/>
            </picture>
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/anniversaire/6.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/anniversaire/6.png') }}">
                <img src="{{ asset('images/cadres/mobile/anniversaire/6.png') }}" alt="Cadre 6" class="relative shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)] z-20"/>
            </picture>
        </div>
        
        <div class="flex flex-col gap-y-7 justify-center items-start lg:w-[600px]">
            <p class="p_base">
                Transformez votre anniversaire en une soirée digne d’Hollywood !
                Offrez à vos invités un photomaton anniversaire qui les fera se sentir comme des stars sur le tapis rouge.
            </p>
            <p class="p_base">
                Et si chaque invité repartait avec un souvenir d'anniversaire unique ?
                Nos impressions haute qualité transforment chaque pose en véritable carte photo personnalisée.
                Ajoutez un message spécial ou des filtres exclusifs pour que chaque cliché devienne un trésor à conserver.
            </p>
            <p class="p_base">
                Faites briller vos invités sous les projecteurs,
                et laissez-les repartir avec des souvenirs photos qu’ils chériront longtemps.
            </p>
        </div>
    </div>
    
</section>

<!-- GIF -->
<section class="section_base">
    <h2 class="title_base">Personnaliser votre Photobooth Anniversaire : Choisissez le Fond Parfait !</h2>
    <div class="flex flex-col lg:flex-row justify-center items-center gap-10">
        <div class="flex flex-col gap-y-7 justify-center items-start lg:w-[600px]">
            <p class="p_base">
                Faites entrer vos invités dans un univers magique dès le premier cliché ! 
            </p>
            <p class="p_base">
                Pourquoi se contenter de simples photos quand vous pouvez transformer
                chaque prise en un véritable tableau ? Avec nos toiles de fond grand format
                pour photobooth anniversaire, créez un décor qui suscite l’admiration.
            </p>
            <p class="p_base">
                Nos fonds photobooth ne sont pas juste des arrière-plans,
                ils sont la toile parfaite pour capturer les sourires et les éclats de rire.
                Offrez à vos invités un décor immersif avec nos cadres photobooth personnalisés
                et laissez-les s’amuser comme des stars sous les projecteurs.
            </p>
            <p class="p_base">
                Chaque fond personnalisé est conçu avec des matériaux haut
                de gamme pour garantir des photos instantanées spectaculaires
                à chaque prise. Prêt à élever votre événement au niveau supérieur ?
                Faites un devis dès maintenant pour réserver le photobooth.
            </p>
        </div>

        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/gif.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/tablet/gif.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/gif.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
</section>

<!-- Vidéos -->
<section class="section_base_padding_bottom">
    <h2 class="title_base">360 Photobooth Anniversaire</h2>
    <p class="p_base">
        Dites adieu aux soirées d’anniversaire sans éclat !
        Avec notre photobooth 360 et sa cabine LED, 
        préparez-vous à faire monter l’ambiance d'un cran.
    </p>

    <p class="p_base">
        Le meilleur ? Vos invités se verront en direct sur 
        notre écran géant avec des effets slow-motion bluffants.
        Les rires et les applaudissements fusent, et en quelques secondes,
        chacun repart avec sa vidéo grâce à notre station de partage ultra-rapide.
        AirDrop, Email, QR code... en moins de 15 secondes, tout est dans la poche !
    </p>

    <p class="p_base">
        Transformez votre soirée en véritable show !
        Des souvenirs partagés, des vidéos virales, et surtout,
        une équipe qui n’arrêtera pas d’en parler à la machine à café.
        Faites de votre événement un blockbuster dont tout le monde se souviendra !
    </p>

    <div class="flex flex-col lg:flex-row jusitfy-center items-center gap-lg">
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/anniversaire/1.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/tablet/anniversaire/1.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/anniversaire/1.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/anniversaire/2.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/tablet/anniversaire/2.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/anniversaire/2.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/anniversaire/3.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/tablet/anniversaire/3.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/anniversaire/3.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/anniversaire/4.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/tablet/anniversaire/4.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/anniversaire/4.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
    
</section>

<!-- Evenements -->
<section class="section_base">
    <div class="grid grid-cols-1 gap-12 lg:gap-xl md:grid-cols-2">
        <div class="flex flex-col items-center bg-custom-blue rounded-md p-4 gap-y-2">
            <a href="{{ route('photobooth') }}">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/evenements/pc/anniversaire/1.png') }}">
                    <source media="(min-width: 768px)" srcset="{{ asset('images/evenements/tablet/anniversaire/1.png') }}">
                    <img src="{{ asset('images/evenements/mobile/anniversaire/1.png') }}" alt="Photobooth Anniversaire" />
                </picture>
            </a>
            <h3 class="title_base text-white text-xl">Photobooth Anniversaire</h3>
            <a href="{{ route('photobooth') }}" class="button_base font-arimo text-xs font-normal text-black bg-white hover:text-white">En savoir +</a>
        </div>
        <div class="flex flex-col items-center bg-custom-blue rounded-md p-4 gap-y-2">
            <a href="{{ route('360') }}">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/evenements/pc/anniversaire/2.png') }}">
                    <source media="(min-width: 768px)" srcset="{{ asset('images/evenements/tablet/anniversaire/2.png') }}">
                    <img src="{{ asset('images/evenements/mobile/anniversaire/2.png') }}" alt="360 Video Anniversaire" />
                </picture>
            </a>
            <h3 class="title_base text-white text-xl">360 Video Anniversaire</h3>
            <a href="{{ route('360') }}" class="button_base font-arimo text-xs font-normal text-black bg-white hover:text-white">En savoir +</a>
        </div>
    </div>
    
</section>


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

<!-- Stats -->
<section class="section_base p-0">
    <div class="bg-color-blue-sky py-8 w-full h-[130px] md:h-[160px] lg:h-[200px] flex justify-center items-center">
        <h2 class="title_base font-league-spartan text-white text-3xl md:text-title_tablet lg:text-title_pc uppercase md:max-w-[400px] lg:max-w-full">Le photobooth en 6 chiffres !</h2>
    </div>

    <div class="flex flex-col lg:flex-row items-center justify-center gap-sm md:gap-base lg:gap-xl lg:py-12">
        <div class="flex flex-col items-center justify-center gap-y-4">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/stats/pc/1.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/icones/stats/tablet/1.png') }}">
                <img src="{{ asset('images/icones/stats/mobile/1.png') }}" alt="Calendrier icone" />
            </picture>
            <h3 class="title_base font-league-spartan text-xl md:text-mid_tablet lg:text-title_mobile">Évènements Servis</h3>
            <p class="p_base font-anton text-6xl text-color-dark text-left md:text-big_tablet lg:text-big_pc">+100</p>
        </div>
    
        <div class="flex flex-col items-center justify-center gap-y-4">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/stats/pc/2.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/icones/stats/tablet/2.png') }}">
                <img src="{{ asset('images/icones/stats/mobile/2.png') }}" alt="Photo icone" />
            </picture>        
            <h3 class="title_base font-league-spartan text-xl md:text-mid_tablet lg:text-title_mobile">Photo Capturé</h3>
            <p class="p_base font-anton text-6xl text-color-dark md:text-big_tablet lg:text-big_pc">13 500</p>
        </div>
    
        <div class="flex flex-col items-center justify-center gap-y-4">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/stats/pc/3.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/icones/stats/tablet/3.png') }}">
                <img src="{{ asset('images/icones/stats/mobile/3.png') }}" alt="Nombre icone" />
            </picture>            
            <h3 class="title_base font-league-spartan text-xl md:text-mid_tablet lg:text-title_mobile">Nombre de sourire</h3>
            <p class="p_base font-anton text-6xl text-color-dark md:text-big_tablet lg:text-big_pc">40 500</p>
        </div>
    </div>
    

    <div class="flex flex-col items-center justify-center gap-y-14 bg-black px-6 py-16 w-full">
        <div class="flex flex-col lg:flex-row items-center justify-center gap-y-24">
            <div class="flex flex-col items-center justify-center gap-y-4 lg:gap-y-14">
                <h3 class="title_base text-white uppercase md:text-title_mobile pb-4">Mariages</h3>
                <div class="relative w-52 h-52 lg:w-64 lg:h-64">
                    <svg class="w-full h-full transform -rotate-90">
                        <circle cx="50%" cy="50%" r="45%" stroke-width="10%" stroke="#d3d3d3" fill="none"></circle>
                        <circle cx="50%" cy="50%" r="45%" stroke-width="10%" stroke="#00AC9F" fill="none" class="progress-circle" data-percentage="70" stroke-linecap="round"></circle>
                    </svg>
                    <div class="font-agrandir absolute inset-0 flex items-center justify-center text-6xl font-bold text-white">70%</div>
                </div>
                <p class="p_white text-center md:w-[400px] pt-5 lg:w-3/5">
                    70% des mariages incluent désormais une forme d'animation intéractive,
                    le photobooth étant l'option la plus populaire.
                </p>
            </div>
    
            <div class="flex flex-col items-center justify-center gap-y-4 lg:gap-y-14">
                <h3 class="title_base text-white uppercase md:text-title_mobile pb-4">Utilisation</h3>
                <div class="relative w-52 h-52 lg:w-64 lg:h-64">
                    <svg class="w-full h-full transform -rotate-90">
                        <circle cx="50%" cy="50%" r="45%" stroke-width="10%" stroke="#f1f1f1" fill="none"></circle>
                        <circle cx="50%" cy="50%" r="45%" stroke-width="10%" stroke="#00AC9F" fill="none" class="progress-circle" data-percentage="80" stroke-linecap="round"></circle>
                    </svg>
                    <div class="font-agrandir absolute inset-0 flex items-center justify-center text-6xl font-bold text-white">80%</div>
                </div>
                <p class="p_white text-center md:w-[400px] pt-5">
                    80% des invités intéragissent au moins 
                    une fois avec le photobooth pendant l’évènement.
                </p>
            </div>
    
            <div class="flex flex-col items-center justify-center gap-y-4 lg:gap-y-14">
                <h3 class="title_base text-white uppercase md:text-title_mobile pb-4">
                    <span class="block md:inline">Photobooth </span> 
                    <span class="block md:inline">personnalisé</span>
                     
                </h3>
                <div class="relative w-52 h-52 lg:w-64 lg:h-64">
                    <svg class="w-full h-full transform -rotate-90">
                        <circle cx="50%" cy="50%" r="45%" stroke-width="10%" stroke="#f1f1f1" fill="none"></circle>
                        <circle cx="50%" cy="50%" r="45%" stroke-width="10%" stroke="#00AC9F" fill="none" class="progress-circle" data-percentage="90" stroke-linecap="round"></circle>
                    </svg>
                    <div class="font-agrandir absolute inset-0 flex items-center justify-center text-6xl font-bold text-white">90%</div>
                </div>
                <p class="p_white text-center md:w-[400px] pt-5 lg:w-3/5">
                    90% des mariés qui ont opté pour un photobooth personnalisé estiment
                    que cela a ajouté une touche unique à leur réception.
                </p>
            </div>
        </div>
        
        <!-- Bouton placé en dehors du flex parent -->
        <a href="{{ route('devis') }}" class="button_base mt-8">Je fais ma demande</a>
    </div>
</section>

<faq :faqs="{{ json_encode([
    [
        "question" => "Quelle est la durée idéale pour un photobooth lors d'un anniversaire ?",
        "answer" => "La durée idéale pour un <strong>photobooth anniversaire</strong> dépend du 
                    nombre dʼinvités et du déroulement de votre fête. <br/><br/>

                    En général, <strong>2 à 4 heures</strong> suffisent pour que tous vos convives puissent profiter de 
                    lʼanimation. Que ce soit pendant le cocktail, le gâteau ou entre les 
                    moments forts, le <strong>photobooth</strong> sʼadapte à votre planning pour 
                    capturer chaque instant inoubliable.",
    ],
    [
        "question" => "Peut-on inclure un livre d'or photo pour que les invités laissent des messages ?",
        "answer" => "Oui, nous proposons un <strong>livre d'or photo</strong> pour votre <strong>photobooth anniversaire</strong>. <br/><br/>

                    Chaque impression peut être doublée : une pour vos invités et une à coller dans le livre dʼor. <br/><br/>

                    Vos proches peuvent y ajouter des messages personnalisés, laissant derrière eux des souvenirs 
                    touchants et uniques à chérir après la fête.",
    ],
    [
        "question" => "Quelles sont les meilleures options pour un photobooth lors d'un anniversaire d'enfant ?",
        "answer" => "Pour un <strong>photobooth anniversaire enfant</strong>, nous recommandons des options amusantes et adaptées aux plus jeunes : <br/><br/>

                    <ul class='list-disc !px-10'>
                        <li><strong>Accessoires rigolos et colorés :</strong> Chapeaux, lunettes, pancartes 
                        drôles.</li>
                        <li><strong>Décorations personnalisées :</strong> Thèmes de licornes, super-héros 
                        ou animaux.</li>
                        <li><strong>Impressions instantanées :</strong> Les enfants adorent repartir avec 
                        leur propre photo. Ces éléments transforment le <strong>photobooth 
                        anniversaire</strong> en une animation mémorable et fun, parfaite pour 
                        captiver lʼattention des petits invités.</li>
                    </ul>",
    ],
    [
        "question" => "Proposez-vous des options de personnalisation pour les impressions (cadre, logo, texte) ?",
        "answer" => "Bien sûr ! Avec notre <strong>photobooth anniversaire</strong>, vous pouvez personnaliser vos impressions pour refléter lʼambiance de votre fête. <br/><br/>

                    Choisissez un <strong>cadre photo unique</strong>, ajoutez un logo ou un texte spécial, comme un message de remerciement ou la date de lʼévénement. <br/><br/>

                    Ces touches rendent chaque photo unique et mémorable pour vos invités.",
    ],
    [
        "question" => "Quels sont les délais pour obtenir les photos numériques après lʼanniversaire ?",
        "answer" => "Les photos numériques prises lors de votre <strong>photobooth anniversaire</strong> seront disponibles dans un <strong>délai de 7 jours maximum</strong>. <br/><br/>

                    Vous recevrez un lien sécurisé pour télécharger toutes les photos, prêtes à être partagées avec vos invités pour prolonger les souvenirs de cette journée spéciale.",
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