@extends('app')

@section('title', 'SoBoothParis - Photobooth Mariage')

@section('content')
<!-- Premier fond blanc -->

<!-- Location de Photobooth-->
<section class="section_base pt-[30px]">
    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/accueil/bannieres/mariage/pc.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/accueil/bannieres/mariage/tablet.png') }}">
        
        <img src="{{ asset('images/accueil/bannieres/mariage/mobile.png') }}" alt="Location Photobooth bannière"/>
    </picture>
</section>

<section class="section_base">

    <h1 class="title_base">Photobooth Mariage</h1>
    <!-- <dynamic-title title="Location Photobooth"></dynamic-title> -->
    <p class="p_base">
        Préparez-vous à capturer des souvenirs uniques grâce à notre photobooth mariage en location !
        Chez So Booth, chaque cliché devient un éclat de rire, une complicité partagée. 
        Imaginez un coin photobooth spécialement aménagé pour votre grand jour,
        avec des accessoires photobooth personnalisés qui reflètent votre style unique.
        Nos cadres photobooth mariage et décors soignés transformeront chaque photo en un véritable trésor.
    </p>
    <p class="p_base">
        Oubliez les photos traditionnelles et rigides !
        Avec notre location de photobooth mariage, vos invités se laisseront aller à des poses spontanées et mémorables devant notre photobox interactive.
        Offrez-leur une expérience ludique et immersive qui fera briller votre réception et créera des souvenirs à chérir pour toujours.

    </p>
    <p class="p_base">
        Laissez vos invités s'amuser et se détendre devant nos caméras,
        pour des photos qui feront vibrer vos albums pendant des années.
        Avec notre service de photobooth mariage, chaque instant devient une fête à immortaliser.
    </p>
</section>

<!-- Catalogue de Bornes Photo : Des options pour chaque occasion ! -->
<section class="section_base_padding_bottom gap-y-14">
    <h2 class="title_base leading-7 md:leading-0">Découvrez notre catalogue de Photobooth Mariage </h2>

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
    <h2 class="title_base">Location Photobooth Mariage 
        en Île-de-France</h2>
    
    <div class="flex flex-col lg:flex-row justify-center items-center gap-8">
        <picture class="flex justify-center items-center lg:w-1/2">
            <source media="(min-width: 1440px)" srcset="{{ asset('images/accueil/idf/mariage/pc.png') }}">
            <source media="(min-width: 768px)" srcset="{{ asset('images/accueil/idf/mariage/tablet.png') }}">
            <img src="{{ asset('images/accueil/idf/mariage/mobile.png') }}" alt="Idf image" class="rounded-xl"/>
        </picture>
        
        <div class="flex flex-col gap-y-7 justify-center items-start lg:w-2/3">
            <p class="p_white">
                Votre mariage approche à grands pas et vous cherchez une animation qui fera l’unanimité ? 
            </p>
            <p class="p_white">
                La location de photobooth mariage est la solution idéale pour transformer chaque sourire en souvenir mémorable. 
            </p>
            <p class="p_white">
                Créez un coin photobooth unique avec des accessoires photobooth pour capturer des moments fun et spontanés.
            </p>
            <p class="p_white">
                Que vous souhaitiez un cadre photobooth mariage personnalisé ou un décor thématique, notre photobox interactive apporte une touche de magie à chaque photo.
            </p>
            <p class="p_white">
                Notre service de photobooth mariage est conçu pour offrir à vos invités une expérience ludique et immersive. 
                Faites de votre réception un véritable festival de rires, où chacun peut se lâcher devant la caméra et créer des souvenirs uniques.
            </p>
        </div>      
    </div>
    
</section>

<!-- Cadres photos NEW -->
<section class="section_base gap-y-sm">
    <h2 class="font-sf-pro-display text-center text-title_mobile md:text-title_tablet lg:text-title_pc text-color-blue-sky">
        Des formats de cadre photobooth mariage
        <span id="animated-varied" class="title_card px-4 whitespace-nowrap">
            <span class="letter">v</span>
            <span class="letter">a</span>
            <span class="letter">r</span>
            <span class="letter">i</span>
            <span class="letter">é</span>
            <span class="letter">s</span>
        </span>
    </h2>
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-lg">
        <div class="flex justify-center items-center">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/mariage/pc/1.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/mariage/tablet/1.png') }}">
                <img src="{{ asset('images/cadres/mariage/mobile/1.png') }}" alt="Cadre 1" class="shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)]"/>
            </picture>
        </div>
        
        <div class="flex flex-col justify-center lg:justify-between items-center gap-lg">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/mariage/pc/2.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/mariage/tablet/2.png') }}">
                <img src="{{ asset('images/cadres/mariage/mobile/2.png') }}" alt="Cadre 2" class="shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)]"/>
            </picture>
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/mariage/pc/3.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/mariage/tablet/3.png') }}">
                <img src="{{ asset('images/cadres/mariage/mobile/3.png') }}" alt="Cadre 3" class="shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)]"/>
            </picture>
        </div>
        
        <div class="flex justify-center items-center">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/mariage/pc/4.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/mariage/tablet/4.png') }}">
                <img src="{{ asset('images/cadres/mariage/mobile/4.png') }}" alt="Cadre 4" class="shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)]"/>
            </picture>
        </div>
        
        <div class="flex justify-center items-center">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/mariage/pc/5.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/mariage/tablet/5.png') }}">
                <img src="{{ asset('images/cadres/mariage/mobile/5.png') }}" alt="Cadre 5" class="shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)]"/>
            </picture>
        </div>
    </div>  

    <a href="{{ route('devis') }}" class="button_base mt-16">Estimer mon prix</a>
</section>

<!-- L'art de personnaliser votre photomaton -->
<section class="section_base">
    <h2 class="title_base">Photobooth Personnalisé : 
        Style et couleurs !</h2>
    <div class="flex flex-col lg:flex-row justify-center items-center gap-10">
        <div class="flex pb-16 lg:pb-0">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/mariage/pc/8.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/mariage/tablet/8.png') }}">
                <img src="{{ asset('images/cadres/mariage/mobile/8.png') }}" alt="Cadre 8" class="relative shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)] translate-y-16 -rotate-[8deg] z-20"/>
            </picture>
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/mariage/pc/7.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/mariage/tablet/7.png') }}">
                <img src="{{ asset('images/cadres/mariage/mobile/7.png') }}" alt="Cadre 7" class="relative shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)] translate-y-8 -rotate-[4deg] z-10"/>
            </picture>
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/mariage/pc/6.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/mariage/tablet/6.png') }}">
                <img src="{{ asset('images/cadres/mariage/mobile/6.png') }}" alt="Cadre 6" class="relative shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)] z-20"/>
            </picture>
        </div>
        
        <div class="flex flex-col gap-y-7 justify-center items-start lg:w-[600px]">
            <p class="p_base">
                Qui a dit que les souvenirs de mariage étaient tous pareils ? 
                Avec notre photobooth personnalisé, chaque cliché devient une œuvre d'art, où vous êtes la star !
                Imaginez un coin photobooth orné de cadres photobooth mariage et d'accessoires photobooth, le tout avec un décor photobooth sur mesure.

            </p>
            <p class="p_base">
                Chez So Booth Paris, vous pouvez choisir parmi plus de 500 filtres ou même créer un filtre sur mesure pour votre événement.
                Ajoutez une photobox interactive ou une borne photobooth pour capturer des moments inoubliables et spontanés.

            </p>
            <p class="p_base">
                Votre mariage mérite son propre style.
                Offrez à vos invités une expérience fun et mémorable qui durera bien au-delà de cette journée.
                Vos photos deviendront des trésors à chérir !
            </p>
        </div>
    </div>
    
</section>

<!-- GIF -->
<section class="section_base">
    <h2 class="title_base">Nos toiles de fond pour Photobooth Mariage</h2>
    <div class="flex flex-col lg:flex-row justify-center items-center gap-10">
        <div class="flex flex-col gap-y-7 justify-center items-start lg:w-[600px]">
            <p class="p_base">
                Transformez chaque photo de votre mariage en chef-d'œuvre avec nos toiles de fond photobooth mariage !
                Que vous souhaitiez un fond photobooth champêtre, un décor élégant ou des accessoires pour photobooth mariage,
                nous avons tout pour créer le cadre idéal. Nos toiles, de 2m40 par 2m40, s’intègrent parfaitement à votre coin photobooth pour un effet garanti.
            </p>
            <p class="p_base">
                Avec des cadres photobooth personnalisables et des options comme des fonds photobooth champêtres,
                nous sublimons chaque instant. Que votre thème soit chic, bohème ou romantique,
                nos toiles s'adaptent pour des photos mémorables.
            </p>
            <p class="p_base">
                Vous avez une idée précise en tête ? 
                Optez pour un décor photobooth sur mesure pour que chaque détail soit à votre image.
                Offrez à vos invités une expérience inoubliable avec un cadre photobooth personnalisé 
                et des accessoires pour capturer des souvenirs authentiques.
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
    <h2 class="title_base">Photobooth 360 Mariage : Une Expérience Immersive pour des Souvenirs à 360°</h2>
    <p class="p_base">
        Envie d'épater vos invités ? Découvrez notre cabine LED autour du photobooth 360, conçue pour créer un espace immersif exclusif.
        Grâce à ses LED, cette cabine apporte une ambiance captivante tout en contrôlant parfaitement la lumière.
    </p>

    <p class="p_base">
        Mais ce n’est pas tout ! Imaginez vos invités admirant en direct leurs vidéos sur notre télévision intégrée.
        Chaque vidéo, avec ses effets de slow-motion et le filtres personnalisé,
        est projetée en grand format pour un effet wow garanti. Vos invités adoreront se voir instantanément à l’écran,
        comme une pré-visualisation immersive avant de récupérer leurs souvenirs.
    </p>

    <p class="p_base">
        Et pour rendre l'expérience encore plus fluide, notre station de partage est située juste en face de l'écran.
    </p>

    <p class="p_base">
        Pendant qu’un invité visionne sa vidéo, 
        les autres peuvent facilement la récupérer via AirDrop, SMS, Email, ou QR code.
        En seulement 15 secondes, vos vidéos sont prêtes avec tous les effets, pour des souvenirs que chacun emportera avec lui.
    </p>

    <div class="flex flex-col lg:flex-row jusitfy-center items-center gap-lg">
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/mariage/pc/1.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/mariage/tablet/1.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mariage/mobile/1.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/mariage/pc/2.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/mariage/tablet/2.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mariage/mobile/2.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/mariage/pc/3.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/mariage/tablet/3.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mariage/mobile/3.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/mariage/pc/4.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/mariage/tablet/4.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mariage/mobile/4.mp4') }}" type="video/mp4">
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
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/evenements/pc/mariage/1.png') }}">
                    <source media="(min-width: 768px)" srcset="{{ asset('images/evenements/tablet/mariage/1.png') }}">
                    <img src="{{ asset('images/evenements/mobile/mariage/1.png') }}" alt="Photobooth mariage" />
                </picture>
            </a>
            <h3 class="title_base text-white text-xl">Photobooth Mariage</h3>
            <a href="{{ route('photobooth') }}" class="button_base font-arimo text-xs font-normal text-black bg-white hover:text-white">En savoir +</a>
        </div>
        <div class="flex flex-col items-center bg-custom-blue rounded-md p-4 gap-y-2">
            <a href="{{ route('360') }}">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/evenements/pc/mariage/2.png') }}">
                    <source media="(min-width: 768px)" srcset="{{ asset('images/evenements/tablet/mariage/2.png') }}">
                    <img src="{{ asset('images/evenements/mobile/mariage/2.png') }}" alt="360 Videobooth Mariage" />
                </picture>
            </a>
            <h3 class="title_base text-white text-xl">360 Videobooth Mariage</h3>
            <a href="{{ route('360') }}" class="button_base font-arimo text-xs font-normal text-black bg-white">En savoir +</a>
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
        "question" => "Proposez-vous des accessoires élégants adaptés pour un mariage ?",
        "answer" => "Absolument ! Nous proposons des <strong>accessoires premium 
                    spécialement conçus pour les mariages</strong>, alliant élégance et 
                    humour. <br/><br/>

                    Imaginez vos invités posant avec des pancartes stylées 
                    comme <strong>Mr. Right, Mrs. Right</strong>, ou encore <strong>Wedding Crasher</strong> et 
                    <strong>Itʼs a Lit</strong>. <br/><br/>

                    Nous ajoutons aussi des éléments symboliques comme 
                    des bagues ou des pancartes <strong>New Couple</strong>.",
    ],
    [
        "question" => "Quelle formule recommandez-vous pour un mariage de grande envergure ?",
        "answer" => "Pour un mariage de grande envergure, nous recommandons notre 
                    <strong>formule Prestige</strong>. <br/><br/>

                    Elle inclut un service complet, avec des 
                    animations interactives, des accessoires premium, et une durée 
                    adaptée pour que tous vos invités puissent en profiter.",
    ],
    [
        "question" => "Est-il possible d'intégrer un livre d'or audio avec le photobooth ?",
        "answer" => "Oui, il est tout à fait possible dʼintégrer un <strong>livre d'or audio</strong> avec le 
                    photobooth. <br/><br/>

                    Vos invités pourront laisser des messages vocaux 
                    directement via une option dédiée, enregistrant leurs vœux, 
                    anecdotes ou félicitations. <br/><br/>

                    Ces messages, souvent plus personnels et spontanés quʼun texte écrit, deviennent un souvenir émouvant à 
                    réécouter après lʼévénement. <br/><br/>

                    Une manière originale de compléter 
                    les souvenirs visuels par une touche sonore inoubliable !",
    ],
    [
        "question" => "Combien de temps à l'avance dois-je réserver pour garantir la disponibilité ?",
        "answer" => "Nous vous conseillons de réserver votre <strong>photobooth mariage</strong> au 
                    moins <strong>9 à 12 mois à lʼavance</strong>, surtout si votre date tombe pendant la 
                    haute saison des mariages. <br/><br/>

                    Cela vous garantit la disponibilité de la 
                    formule souhaitée et des options comme les accessoires premium 
                    ou le livre dʼor. <br/><br/>

                    Pour des réservations de dernière minute, 
                    contactez-nous rapidement : nous ferons tout pour répondre à votre 
                    demande si la date est encore libre !",
    ],
    [
        "question" => "Comment le photobooth peut-il être intégré au planning de la soirée (cérémonie, cocktail, dîner) ?",
        "answer" => "Le <strong>photobooth</strong> sʼintègre parfaitement à chaque moment clé de 
                    votre soirée : <br/><br/>

                    <ul class='list-disc !px-10'>
                        <li><strong>Pendant le cocktail :</strong> Une animation idéale pour divertir vos 
                        invités pendant que vous prenez vos photos officielles.</li>
                        <li><strong>Au cours du dîner :</strong> Il permet des pauses fun entre les plats, 
                        sans perturber le déroulement.</li>
                        <li><strong>Après lʼouverture du bal :</strong> Une activité parfaite pour maintenir 
                        lʼénergie et captiver vos convives.</li>
                    </ul>  
                    <br/>

                    Nous pouvons adapter les horaires de mise en service selon votre 
                    programme pour maximiser son impact tout au long de lʼévénement.",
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