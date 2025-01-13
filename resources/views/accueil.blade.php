@extends('app')

@section('title', 'SoBoothParis - Location Photobooth')

@section('content')
<!-- Premier fond blanc -->

<!-- Location de Photobooth-->
<section class="section_base pt-[30px]">
    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/accueil/bannieres/pc.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/accueil/bannieres/tablet.png') }}">
        
        <img src="{{ asset('images/accueil/bannieres/mobile.png') }}" alt="Location Photobooth bannière"/>
    </picture>
</section>

<section class="section_base">

    <h1 class="title_base">Location de Photobooth</h1>
    <!-- <dynamic-title title="Location Photobooth"></dynamic-title> -->
    <p class="p_base">
        Préparez-vous à être flashés ! Chez So Booth Paris, nous faisons de la location de photobooth
        une véritable aventure, pas juste un clic sur un bouton. Imaginez un monde où chaque sourire, chaque grimace et
        chaque pose devient un trésor mémorable.
    </p>
    <p class="p_base">
        Que vous planifiez le mariage de l'année, une fête d'anniversaire ou une réunion de famille,
        ou une réunion de famille où même l'oncle le plus réservé se lâche, 
        notre gamme de photobooth personnalisés est là pour épicer chaque occasion. 
        Oubliez la location de photomaton classique, plongez dans l'univers So Booth Paris et 
        découvrez nos tarifs qui ne feront pas pleurer votre portefeuille.
    </p>
    <p class="p_base">
        Embarquez dans l'expérience unique du photobooth, où personnaliser votre expérience devient une partie de plaisir.
        Chaque animation photo booth est une promesse de rire, de partage et de souvenirs inoubliables, 
        faisant de chaque instant un moment d'exception.
    </p>
</section>

<!-- Catalogue de Bornes Photo : Des options pour chaque occasion ! -->
<section class="section_base_padding_bottom gap-y-14">
    <h2 class="title_base leading-7 md:leading-0">Catalogue de Bornes Photo : Des options pour chaque occasion !</h2>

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

<!-- Pourquoi Louer un Photobooth ? Transformez Votre Soirée en Légende ! -->
<section class="section_base pt-[30px] bg-color-dark">
    <h2 class="title_base">
        <span class="inline md:block">Pourquoi Louer un Photobooth ? </span>
        <span class="inline md:block">Transformez Votre Soirée en Légende !</span>
    </h2>
    <!-- <dynamic-title title="Location Photobooth"></dynamic-title> -->
    <p class="p_white">
        Envie de marquer les esprits ? La location d'un photobooth catapulte votre événement de "sympa" à "spectaculaire" !
        C'est le secret pour des photos hilarantes, des rires ininterrompus et des souvenirs qui collent aux réfrigérateurs bien après la fête.
        Avec des options infinies de personnalisation, chaque clic reflète votre style unique, rendant votre soirée absolument inoubliable.
    </p>
    <p class="p_white">
        Un photobooth, c'est bien plus qu'une animation : c'est une invitation à l'amusement pur, 
        garantissant que chaque invité reparte avec un sourire.
        Prêt à faire de votre fête le nouvel incontournable ? 
        Contactez-nous et offrez à vos convives l'expérience ultime qu'ils méritent. Faites le pas,
        osez l'exceptionnel avec un photobooth, et regardez votre événement devenir la légende de demain !
    </p>

    <a href="{{ route('devis') }}" class="button_base">Estimer mon prix</a>
</section>

<!-- Un Photobooth 100% Personnalisé -->
<section class="section_base bg-color-dark">
    <h2 class="title_base">Un Photobooth 100% Personnalisé</h2>

    <p class="p_white">
        Vous rêvez d'un événement qui sort de l'ordinaire, où chaque détail reflète votre personnalité ?  
        Ne cherchez pas plus, un photobooth 100% personnalisé est exactement ce qu'il vous faut ! 
    </p>
    <p class="p_white">
        Chez nous, la personnalisation n'est pas juste un terme marketing : c'est une promesse. 
        Des écrans d'accueil qui accueillent vos invités par votre nom,des fonds de décor de divers motif, des accessoires de tout type et un filtre personnalisé 
        de A à Z selon vos désirs, choisis spécialement pour s'aligner avec le thème de votre soirée. 
    </p>

    <p class="p_white">
        Ensemble, nous transformons chaque photobooth en une pièce maîtresse de votre événement. 
        Pourquoi se contenter d'un souvenir générique quand chaque photo peut être une extension de votre événement ?
        Que ce soit pour un mariage féérique, une fête d'anniversaire épique, ou une cérémonie, 
        notre photobooth personnalisé est le moyen idéal pour marquer les esprits.
    </p>

    
    <a href="{{ route('devis') }}" class="button_rainbow relative">
        <picture>
            <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/magiciens/pc.png') }}">
            <source media="(min-width: 768px)" srcset="{{ asset('images/icones/magiciens/tablet.png') }}">
            <img src="{{ asset('images/icones/magiciens/mobile.png') }}" alt="Baguette magique" class="absolute -top-1/2 -left-1/2"/>
        </picture>
        Faire un devis gratuitement
    </a>
</section>

<!-- IDF -->
<section class="section_base bg-color-dark">
    <h2 class="text-[21.333px] title_base">Location photobooth en Île-de-France et dans les régions voisines</h2>
    
    <div class="flex flex-col lg:flex-row justify-center items-center gap-8">
        <picture class="flex justify-center items-center lg:w-1/2">
            <source media="(min-width: 1440px)" srcset="{{ asset('images/accueil/idf/pc.png') }}">
            <source media="(min-width: 768px)" srcset="{{ asset('images/accueil/idf/tablet.png') }}">
            <img src="{{ asset('images/accueil/idf/mobile.png') }}" alt="Idf image"/>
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

<!-- Savoir Faire -->
<section class="section_base bg-color-dark gap-y-lg">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-lg lg:gap-xl">
        <!-- Réactivité -->
        <div class="flex flex-col items-center gap-y-base lg:gap-y-pc_lg">
            <div class="flex flex-col items-center gap-y-xs lg:gap-y-pc_xs">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/cards/pc/fusee.png') }}">
                    <source media="(min-width: 768px)" srcset="{{ asset('images/icones/cards/tablet/fusee.png') }}">
                    <img src="{{ asset('images/icones/cards/mobile/fusee.png') }}" alt="Réactivité" />
                </picture>
                <h3 class="title_savoir_faire">Réactivité</h3>
            </div>
            
            <p class="p_savoir_faire text-base md:w-[400px] lg:w-[500px] lg:text-xl lg:text-justify">
                Nous garantissons une réponse rapide aux diverses demandes des clients, dans toute
                l'Île-de-France, en moins de 24H. Contactez-nous par téléphone pour les
                événements de dernières minutes.
            </p>
        </div>

        <!-- Services Personnalisés -->
        <div class="flex flex-col items-center gap-y-base lg:gap-y-pc_lg">
            <div class="flex flex-col items-center gap-y-xs lg:gap-y-pc_xs">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/cards/pc/lampe.png') }}">
                    <source media="(min-width: 768px)" srcset="{{ asset('images/icones/cards/tablet/lampe.png') }}">
                    <img src="{{ asset('images/icones/cards/mobile/lampe.png') }}" alt="Services Personnalisés" />
                </picture>
                <h3 class="title_savoir_faire">Services Personnalisés</h3>
            </div>
            
            <p class="p_savoir_faire text-base md:w-[400px] lg:w-[500px] lg:text-xl lg:text-justify">
                Bénéficiez de notre expérience pour avoir 
                des conseils personnalisés sur l’emplacement
                idéal du photobooth pour faire les plus belles photos.
            </p>
        </div>

        <!-- Flexibilité -->
        <div class="flex flex-col items-center gap-y-base lg:gap-y-pc_lg">
            <div class="flex flex-col items-center gap-y-xs lg:gap-y-pc_xs">
                <picture>
                    <source media="(min-width: 768px)" srcset="{{ asset('images/icones/cards/tablet/flex.png') }}">
                    <img src="{{ asset('images/icones/cards/mobile/flex.png') }}" alt="Flexibilité" />
                </picture>
                <h3 class="title_savoir_faire">Flexibilité</h3>
            </div>
            
            <p class="p_savoir_faire text-base md:w-[400px] lg:w-[500px] lg:text-xl lg:text-justify">
                Vous avez la possibilité de choisir les
                horaires qui vous conviennent le mieux, 
                quelque soit le jour de l'événement.
            </p>
        </div>

        <!-- Transparence -->
        <div class="flex flex-col items-center gap-y-base lg:gap-y-pc_lg">
            <div class="flex flex-col items-center gap-y-xs lg:gap-y-pc_xs">
                <picture>
                    <source media="(min-width: 768px)" srcset="{{ asset('images/icones/cards/tablet/transparence.png') }}">
                    <img src="{{ asset('images/icones/cards/mobile/transparence.png') }}" alt="Transparence" />
                </picture>
                <h3 class="title_savoir_faire">Transparence</h3>
            </div>
            
            <p class="p_savoir_faire text-base md:w-[400px] lg:w-[500px] lg:text-xl lg:text-justify">
                Notre politique est basée sur la transparence totale avec une tarification claire et
                sans surprises. Louer un photobooth en toute tranquillité avec notre livraison gratuite dans toute
                l'Île-de-France : votre satisfaction garantie, sans frais supplémentaires.
            </p>
        </div>

        <!-- Confort clé en main -->
        <div class="flex flex-col items-center gap-y-base lg:gap-y-pc_lg">
            <div class="flex flex-col items-center gap-y-xs lg:gap-y-pc_xs">
                <picture>
                    <source media="(min-width: 768px)" srcset="{{ asset('images/icones/cards/tablet/confort.png') }}">
                    <img src="{{ asset('images/icones/cards/mobile/confort.png') }}" alt="Confort clé en main" />
                </picture>
                <h3 class="title_savoir_faire">Confort clé en main</h3>
            </div>
            
            <p class="p_savoir_faire text-base md:w-[400px] lg:w-[500px] lg:text-xl lg:text-justify">
                Vous bénéficiez d’une solution clé en main, 
                en bénéficiant d'un service complet sans avoir 
                à se soucier de l’aspect logistique.
            </p>
        </div>

        <!-- Gain de temps -->
        <div class="flex flex-col items-center gap-y-base lg:gap-y-pc_lg">
            <div class="flex flex-col items-center gap-y-xs lg:gap-y-pc_xs">
                <picture>
                    <source media="(min-width: 768px)" srcset="{{ asset('images/icones/cards/tablet/gain.png') }}">
                    <img src="{{ asset('images/icones/cards/mobile/gain.png') }}" alt="Gain de temps" />
                </picture>
                <h3 class="title_savoir_faire">Gain de temps</h3>
            </div>
            
            <p class="p_savoir_faire text-base md:w-[400px] lg:w-[500px] lg:text-xl lg:text-justify">
                Votre temps est limité et précieux. 
                Faites confiance en notre service clé en main 
                en évitant multiples déplacement pour 
                récupérer/redonner le photomaton.
            </p>
        </div>
    </div>
</section>

<!-- Location Selfie Box : Cheeeese ! -->
<section class="section_base bg-color-dark">
    <h2 class="title_base">Location Selfie Box : Cheeeese !</h2>
    <p class="p_white">
        Saisissez chaque instant magique avec notre borne photo innovante ! 
        Fiez-vous à l'expertise de So Booth Paris, votre partenaire privilégié pour la location de photo booth,
        et injectez une triple dose de sourire dans vos événements. 
    </p>
    <p class="p_white">
        Optez pour notre photobooth à la pointe de la technologie, qui permet une impression immédiate en illimités
        des clichés pour ancrer ces moments joyeux dans le temps. Et n'oubliez pas, avec So Booth Paris, même votre oncle qui ne sourit
        jamais sur les photos finira par afficher son plus beau sourire... ou au moins, il essaiera !
    </p>
</section>

<!-- Photobooth -->
<section class="section_base_padding_bottom bg-color-dark gap-y-lg">
    <h2 class="title_base">La Boîte à Merveilles : Que Cache notre Photobooth ?</h2>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-lg">
        <!-- Colonne 2 (Image principale en première position sur petits/moyens écrans) -->
        <div class="flex justify-center items-center lg:order-2">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/pc/photobooth.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/tablet/photobooth.png') }}">
                <img src="{{ asset('images/mobile/photobooth.png') }}" alt="Borne photobooth" />
            </picture>
        </div>
    
        <!-- Colonne 1 (4 premiers éléments) -->
        <div class="flex flex-col gap-y-lg lg:gap-y-pc_lg lg:order-1">
            <!-- Écran tactile -->
            <div class="flex flex-col items-center gap-y-base">
                <div class="flex flex-col items-center gap-y-xs lg:gap-y-pc_xs">
                    <picture>
                        <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/cards/pc/tactile.png') }}">
                        <source media="(min-width: 768px)" srcset="{{ asset('images/icones/cards/tablet/tactile.png') }}">
                        <img src="{{ asset('images/icones/cards/mobile/tactile.png') }}" alt="Écran tactile" />
                    </picture>
                    <h3 class="title_savoir_faire lg:text-xl">Écran Tactile</h3>
                </div>
                <p class="p_savoir_faire text-base md:w-[400px] lg:text-lg lg:w-[350px]">
                    Une interface ludique et intuitive qui guide vos invités à travers l'expérience
                    photobooth avec la facilité d'un glissement de doigt.
                </p>
            </div>
            
    
            <!-- Filtre personnalisé -->
            <div class="flex flex-col items-center gap-y-base">
                <div class="flex flex-col items-center gap-y-xs lg:gap-y-pc_xs">
                    <picture>
                        <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/cards/pc/filtre.png') }}">
                        <source media="(min-width: 768px)" srcset="{{ asset('images/icones/cards/tablet/filtre.png') }}">
                        <img src="{{ asset('images/icones/cards/mobile/filtre.png') }}" alt="Filtre personnalisé" />
                    </picture>
                    <h3 class="title_savoir_faire lg:text-xl">Filtre personnalisé</h3>
                </div>
                <p class="p_savoir_faire text-base md:w-[400px] lg:text-lg lg:w-[350px]">
                    Customiser votre contour photo selon vos désirs 
                    pour que chaque cliché se transforme en véritables œuvres d'art.  
                </p>
            </div>
    
            <!-- Galerie web -->
            <div class="flex flex-col items-center gap-y-base">
                <div class="flex flex-col items-center gap-y-xs lg:gap-y-pc_xs">
                    <picture>
                        <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/cards/pc/galerie.png') }}">
                        <source media="(min-width: 768px)" srcset="{{ asset('images/icones/cards/tablet/galerie.png') }}">
                        <img src="{{ asset('images/icones/cards/mobile/galerie.png') }}" alt="Galerie web" />
                    </picture>
                    <h3 class="title_savoir_faire lg:text-xl">Galerie web</h3>
                </div>
                <p class="p_savoir_faire text-base md:w-[400px] lg:text-lg lg:w-[350px]">
                    La caverne d'Ali Baba numérique, 
                    où les rires et les sourires de votre soirée
                    sont conservés pour l'éternité.
                </p>
            </div>
    
            <!-- Flash -->
            <div class="flex flex-col items-center gap-y-base">
                <div class="flex flex-col items-center gap-y-xs lg:gap-y-pc_xs">
                    <picture>
                        <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/cards/pc/flash.png') }}">
                        <source media="(min-width: 768px)" srcset="{{ asset('images/icones/cards/tablet/flash.png') }}">
                        <img src="{{ asset('images/icones/cards/mobile/flash.png') }}" alt="Flash" />
                    </picture>
                    <h3 class="title_savoir_faire lg:text-xl">Flash</h3>
                </div>
                <p class="p_savoir_faire text-base md:w-[400px] lg:text-lg lg:w-[350px]">
                    Souriez, vous êtes Flashé ! Capturez le bonheur plus vite que l'éclair.
                </p>
            </div>
        </div>
    
        <!-- Colonne 3 (4 derniers éléments) -->
        <div class="flex flex-col gap-y-lg lg:gap-y-pc_lg lg:order-3">
            <!-- Photo Haute Définition -->
            <div class="flex flex-col items-center gap-y-base">
                <div class="flex flex-col items-center gap-y-xs lg:gap-y-pc_xs">
                    <picture>
                        <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/cards/pc/photo.png') }}">
                        <source media="(min-width: 768px)" srcset="{{ asset('images/icones/cards/tablet/photo.png') }}">
                        <img src="{{ asset('images/icones/cards/mobile/photo.png') }}" alt="Photo Haute Définition" />
                    </picture>
                    <h3 class="title_savoir_faire lg:text-xl">Photo Haute Définition</h3>
                </div>
                <p class="p_savoir_faire text-base md:w-[400px] lg:text-lg lg:w-[350px]">
                    Les tirages photos sont tellement nettes, que vous pourriez 
                    vous demander si vos invités n'ont pas été secrètement recrutés
                    par des agences de mannequins.
                </p>
            </div>
    
            <!-- Impression Instantanée Illimitée -->
            <div class="flex flex-col items-center gap-y-base">
                <div class="flex flex-col items-center gap-y-xs lg:gap-y-pc_xs">
                    <picture>
                        <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/cards/pc/impression.png') }}">
                        <source media="(min-width: 768px)" srcset="{{ asset('images/icones/cards/tablet/impression.png') }}">
                        <img src="{{ asset('images/icones/cards/mobile/impression.png') }}" alt="Impression Instantanée Illimitée" />
                    </picture>
                    <h3 class="title_savoir_faire lg:text-xl">Impression Instantanée Illimitée</h3>
                </div>
                <p class="p_savoir_faire text-base md:w-[400px] lg:text-lg lg:w-[350px]">
                    Imaginez une fête où les photos ne s'épuisent jamais, 
                    comme une fontaine magique de souvenirs qui imprime à l’infini.
                </p>
            </div>
    
            <!-- Mode Boomerang et GIF -->
            <div class="flex flex-col items-center gap-y-base">
                <div class="flex flex-col items-center gap-y-xs lg:gap-y-pc_xs">
                    <picture>
                        <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/cards/pc/boomerang.png') }}">
                        <source media="(min-width: 768px)" srcset="{{ asset('images/icones/cards/tablet/boomerang.png') }}">
                        <img src="{{ asset('images/icones/cards/mobile/boomerang.png') }}" alt="Mode Boomerang et GIF" />
                    </picture>
                    <h3 class="title_savoir_faire lg:text-xl">Mode Boomerang et GIF</h3>
                </div>
                <p class="p_savoir_faire text-base md:w-[400px] lg:text-lg lg:w-[350px]">
                    Pour ceux qui aiment voir leurs amis faire la même grimace, encore et encore.
                </p>
            </div>
    
            <!-- Partage par Email -->
            <div class="flex flex-col items-center gap-y-base">

                <div class="flex flex-col items-center gap-y-xs lg:gap-y-pc_xs">
                    <picture>
                        <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/cards/pc/email.png') }}">
                        <source media="(min-width: 768px)" srcset="{{ asset('images/icones/cards/tablet/email.png') }}">
                        <img src="{{ asset('images/icones/cards/mobile/email.png') }}" alt="Partage par Email" />
                    </picture>
                    <h3 class="title_savoir_faire lg:text-xl">Partage par Email</h3>
                </div>
                <p class="p_savoir_faire text-base md:w-[400px] lg:text-lg lg:w-[350px]">
                    Vos souvenirs livrés plus vite qu'un éclair dans votre espace email.
                </p>
            </div>
        </div>
    </div>
    
</section>

<!-- Filtre 4 étapes -->
<section class="section_base pt-0 relative">
    <h2 id="title" class="title_base absolute top-0 left-0 
                pl-10 pt-4 max-w-52
                md:pl-20 md:pt-20 md:max-w-[500px]
                lg:pl-32 lg:pt-12 lg:max-w-[600px]">
        Votre filtre 
        <span id="animated-text" class="title_card whitespace-nowrap px-4"> 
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
        en 4 étapes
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

<!-- Cadres photos NEW -->
<section class="section_base gap-y-sm">
    <h2 class="font-sf-pro-display text-center text-title_mobile md:text-title_tablet lg:text-title_pc text-color-blue-sky">
        Des formats de cadre photo 
        <span id="animated-varied" class="title_card  px-4 whitespace-nowrap">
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
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/1.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/1.png') }}">
                <img src="{{ asset('images/cadres/mobile/1.png') }}" alt="Cadre 1" class="shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)]"/>
            </picture>
        </div>
        
        <div class="flex flex-col justify-center lg:justify-between items-center gap-lg">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/2.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/2.png') }}">
                <img src="{{ asset('images/cadres/mobile/2.png') }}" alt="Cadre 2" class="shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)]"/>
            </picture>
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/3.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/3.png') }}">
                <img src="{{ asset('images/cadres/mobile/3.png') }}" alt="Cadre 3" class="shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)]"/>
            </picture>
        </div>
        
        <div class="flex justify-center items-center">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/4.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/4.png') }}">
                <img src="{{ asset('images/cadres/mobile/4.png') }}" alt="Cadre 4" class="shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)]"/>
            </picture>
        </div>
        
        <div class="flex justify-center items-center">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/5.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/5.png') }}">
                <img src="{{ asset('images/cadres/mobile/5.png') }}" alt="Cadre 5" class="shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)]"/>
            </picture>
        </div>
    </div>  

    <a href="{{ route('devis') }}" class="button_base mt-16">Estimer mon prix</a>
</section>

<!-- L'art de personnaliser votre photomaton -->
<section class="section_base">
    <h2 class="title_base">L’art de Personnaliser votre Photomaton</h2>
    <div class="flex flex-col lg:flex-row justify-center items-center gap-10">
        <div class="flex pb-16 lg:pb-0">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/8.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/8.png') }}">
                <img src="{{ asset('images/cadres/mobile/8.png') }}" alt="Cadre 8" class="relative shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)] translate-y-16 -rotate-[8deg] z-20"/>
            </picture>
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/7.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/7.png') }}">
                <img src="{{ asset('images/cadres/mobile/7.png') }}" alt="Cadre 7" class="relative shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)] translate-y-8 -rotate-[4deg] z-10"/>
            </picture>
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/6.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/6.png') }}">
                <img src="{{ asset('images/cadres/mobile/6.png') }}" alt="Cadre 6" class="relative shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)] z-20"/>
            </picture>
        </div>
        
        <div class="flex flex-col gap-y-7 justify-center items-start lg:w-[600px]">
            <p class="p_base">
                Qui a dit que les cadres étaient réservés aux musées ?
                Avec nos contours photo personnalisés, chaque photo
                devient une œuvre d'art... où vous êtes la star ! 
            </p>
            <p class="p_base">
                Chez So Booth Paris, vous avez la possibilité entre choisir un filtre dans une base de donnée
                comprenant plus de 500 filtres ou bien nous vous laissons le luxe
                de pouvoir réaliser un filtre 100% sur-mesure en fonction de vos besoins. 
            </p>
            <p class="p_base">
                Votre histoire mérite son propre cadre, et nous sommes là pour le dessiner...
                avec un peu de paillettes ! 
                Vos évènements ne méritent-ils pas ce petit plus qui les rend éternels ?
            </p>
        </div>
    </div>
    
</section>

<!-- GIF -->
<section class="section_base">
    <h2 class="title_base">Notre gamme de toiles de fond qualitatif</h2>
    <div class="flex flex-col lg:flex-row justify-center items-center gap-10">
        <div class="flex flex-col gap-y-7 justify-center items-start lg:w-[600px]">
            <p class="p_base">
                Nous avons une vaste sélection de toiles de fond pour convenir à tous les styles d’évènements.
                Du bois vintage à l’art déco crème en passant par les décors florales, nous avons tout !
            </p>
            <p class="p_base">
                Avec des dimensions généreuses de 2m40 par 2m40, nos backdrops créent 
                un espace captivant qui invite à l'immersion.
                Que ce soit pour un mariage, un anniversaire, ou un évènement professionnel,
                ils offrent un arrière-plan idéal qui sublime chaque photo et chaque instant.
            </p>
            <p class="p_base">
                Chacun de nos toiles de fond sont fabriqués à partir de matériaux qualitatif, 
                garantissant un rendu visuel époustouflant.
                La richesse des textures et la précision des détails feront de chaque photo une œuvre d'art.
            </p>
            <p class="p_base">
                Si vous êtes à la recherche d'un design totalement sur mesure, faites-le nous savoir et nous pouvons réaliser cela pour un supplément.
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
    <h2 class="title_base">360 Vidéo Booth : Soyez la Star à 360°</h2>
    <p class="p_base">
        Le photobooth 360 réinvente l'éclat de chaque fête. 
        Imaginez-vous au centre d'une tornade de joie, où chaque éclat de rire et mouvement est capté sous une pluie d'angles.
        Ici, pas besoin d'être un acrobate pour faire le show : notre caméra tourne autour de vous,
        faisant de chaque geste une scène digne d'un film d'action, mais avec plus de paillettes et moins d'explosions.
        Notre setup complet, doté d'une cabine géante, crée un univers où chaque vidéo est un chef-d'œuvre lumineux.
        Soyez prêts à devenir la star virale, sous un ciel de LEDs, où la qualité rencontre le spectacle pour une expérience inoubliable.
    </p>

    <div class="flex flex-col lg:flex-row jusitfy-center items-center gap-lg">
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/1.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/tablet/1.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/1.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/2.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/tablet/2.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/2.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/3.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/tablet/3.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/3.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/4.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/tablet/4.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/4.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
    
</section>

<!-- Réservez votre expérience 360° dès maintenant -->
<section class="section_base_padding_bottom py-[30px] lg:pb-[70px] bg-color-dark lg:relative lg:items-start">
    <h2 class="title_base text-white">Réservez votre expérience 360° dès maintenant</h2>
    <p class="p_white lg:w-2/3">
        Ne ratez pas l'opportunité de rendre votre fête inoubliable avec la dernière des animations tendances du moment.
        Réservez dès maintenant et préparez-vous à revivre vos moments joyeux encore et encore. 
    </p>
    
    <picture class="lg:absolute lg:right-0 lg:bottom-0 lg:h-full">
        <source media="(min-width: 1440px)" srcset="{{ asset('images/pc/360.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/tablet/360.png') }}">
        <img src="{{ asset('images/mobile/360.png') }}" class="lg:h-full" alt="360"/>
    </picture>

    <div class="flex items-center justify-evenly w-full md:w-2/3">
        <a href="{{ route('360') }}" class="button_base">En savoir +</a>
        <a href="{{ route('devis') }}" class="button_base">Faire un devis</a>
    </div>
</section>

<!-- Filtre personnalisé SM & MD -->
<section class="section_base_padding_bottom grid grid-cols-1 gap-lg md:grid-cols-2 block lg:hidden">
    <a href="{{ route('devis') }}">
        <picture>
            <source media="(min-width: 768px)" srcset="{{ asset('images/cards/filtres/tablet/1.png') }}">
            <img src="{{ asset('images/cards/filtres/mobile/1.png') }}" alt="Slowmotion" 
                class="mx-auto md:ml-auto md:mr-0 border-4 border-color-end rounded-3xl" 
            />
        </picture>
    </a>

    <a href="{{ route('devis') }}">
        <picture>
            <source media="(min-width: 768px)" srcset="{{ asset('images/cards/filtres/tablet/2.png') }}">
            <img src="{{ asset('images/cards/filtres/mobile/2.png') }}" alt="Galerie Web" 
                class="mx-auto md:mr-auto md:ml-0 border-4 border-color-end rounded-3xl" 
            />
        </picture>
    </a>

    <a href="{{ route('devis') }}">
        <picture>
            <source media="(min-width: 768px)" srcset="{{ asset('images/cards/filtres/tablet/3.png') }}">
            <img src="{{ asset('images/cards/filtres/mobile/3.png') }}" alt="Filtre personnalisé" 
                class="mx-auto md:ml-auto md:mr-0 border-4 border-color-end rounded-3xl" 
            />
        </picture>
    </a>

    <a href="{{ route('devis') }}">
        <picture>
            <source media="(min-width: 768px)" srcset="{{ asset('images/cards/filtres/tablet/4.png') }}">
            <img src="{{ asset('images/cards/filtres/mobile/4.png') }}" alt="Vidéo haute définition" 
                class="mx-auto md:mr-auto md:ml-0 border-4 border-color-end rounded-3xl" 
            />
        </picture>
    </a>

    <a href="{{ route('devis') }}">
        <picture>
            <source media="(min-width: 768px)" srcset="{{ asset('images/cards/filtres/tablet/5.png') }}">
            <img src="{{ asset('images/cards/filtres/mobile/5.png') }}" alt="Partage des vidéos" 
                class="mx-auto md:ml-auto md:mr-0 border-4 border-color-end rounded-3xl" 
            />
        </picture>
    </a>

    <a href="{{ route('devis') }}">
        <picture>
            <source media="(min-width: 768px)" srcset="{{ asset('images/cards/filtres/tablet/6.png') }}">
            <img src="{{ asset('images/cards/filtres/mobile/6.png') }}" alt="Éclairage LED" 
                class="mx-auto md:mr-auto md:ml-0 border-4 border-color-end rounded-3xl" 
            />
        </picture>
    </a>
</section>

<!-- Filtre personnalisé LG -->
<section class="section_base_padding_bottom pt-0 -mt-12 hidden lg:block relative z-[1]">
    <div class="flex justify-center items-center gap-x-4">
        <div class="fleche-gauche cursor-pointer">
            <img src="{{ asset('images/cards/filtres/pc/fleche_gauche.png') }}" alt="Flèche gauche">
        </div>
    
        <div class="flex space-x-4" id="carousel">
            <a href="{{ route('devis') }}" id="1" class="vignette cursor-pointer">
                <img src="{{ asset('images/cards/filtres/pc/1.png') }}" alt="Filtre Personnalisé" class="border-4 border-color-end rounded-3xl">
            </a>
        
            <a href="{{ route('devis') }}" id="2" class="vignette cursor-pointer">
                <img src="{{ asset('images/cards/filtres/pc/2.png') }}" alt="Slowmotion" class="border-4 border-color-end rounded-3xl">
            </a>
        
            <a href="{{ route('devis') }}" id="3" class="vignette cursor-pointer">
                <img src="{{ asset('images/cards/filtres/pc/3.png') }}" alt="Galerie Web" class="border-4 border-color-end rounded-3xl">
            </a>
        
            <a href="{{ route('devis') }}" id="4" class="vignette cursor-pointer">
                <img src="{{ asset('images/cards/filtres/pc/4.png') }}" alt="Partage des vidéos" class="border-4 border-color-end rounded-3xl">
            </a>
        
            <a href="{{ route('devis') }}" id="5" class="vignette hidden cursor-pointer">
                <img src="{{ asset('images/cards/filtres/pc/5.png') }}" alt="Éclairage LED" class="border-4 border-color-end rounded-3xl">
            </a>
        
            <a href="{{ route('devis') }}" id="6" class="vignette hidden cursor-pointer">
                <img src="{{ asset('images/cards/filtres/pc/6.png') }}" alt="Vidéo Haute Définition" class="border-4 border-color-end rounded-3xl">
            </a>
        </div>
        
    
        <div class="fleche-droite cursor-pointer">
            <img src="{{ asset('images/cards/filtres/pc/fleche_droite.png') }}" alt="Flèche gauche">
        </div>
    </div>
    <div class="flex justify-center items-center pt-8">
        <img src="{{ asset('images/cards/filtres/pc/main.png') }}" alt="Main">
    </div>

</section>

<!-- Miroir Magique pour Mariages et Anniversaires -->
<section class="section_base pt-[30px] bg-color-dark">
    <h2 class="title_base text-white">Miroir Magique pour Mariages et Anniversaires</h2>

    <div class="flex flex-col items-center justify-center lg:flex-row gap-y-sm md:gap-y-base lg:gap-y-pc">
        <div class="lg:w-1/2 lg:order-1">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/pc/miroir.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/tablet/miroir.png') }}">
                <img src="{{ asset('images/mobile/miroir.png') }}" alt="Miroir" class="mx-auto" />    
            </picture>
        </div>

        <div class="lg:w-1/2 lg:order-2 flex flex-col justify-between gap-y-sm md:gap-y-base lg:gap-y-pc">
            <p class="p_white">
                Découvrez le Miroir Magique, l'invité surprise qui va pimenter vos mariages et anniversaires !
                Plus qu'un simple photobooth, c'est le photographe de soirée dont vous ne saviez pas que vous aviez besoin,
                alliant style élégant et technologie avant-gardiste avec son écran miroir de 43 pouces.
                Souriez, posez, et laissez le Miroir Magique capturer vos moments les plus fous avec une touche d'humour.  
            </p>
            
            <div class="flex items-center justify-evenly w-full">
                <a href="{{ route('miroir') }}" class="button_base">En savoir +</a>
                <a href="{{ route('devis') }}" class="button_base">Faire un devis</a>
            </div>
        </div>
    </div>
</section>

<!-- Options -->
<section class="section_base_padding_bottom grid grid-cols-1 gap-sm md:gap-lg lg:gap-y-base lg:gap-x-0 md:grid-cols-2 lg:grid-cols-4 bg-color-dark relative z-[12]">
    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/options/pc/1.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/options/tablet/1.png') }}">
        <img src="{{ asset('images/cards/options/mobile/1.png') }}" alt="Photo haute définition" 
            class="mx-auto md:ml-auto md:mr-0 lg:mx-auto border-4 border-color-blue-sky rounded-3xl" />
    </picture>

    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/options/pc/2.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/options/tablet/2.png') }}">
        <img src="{{ asset('images/cards/options/mobile/2.png') }}" alt="Flash professionel" class="border-4 border-color-blue-sky rounded-3xl mx-auto md:mr-auto md:ml-0 lg:mx-auto" />
    </picture>

    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/options/pc/3.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/options/tablet/3.png') }}">
        <img src="{{ asset('images/cards/options/mobile/3.png') }}" alt="Filtre personnalisé" class="border-4 border-color-blue-sky rounded-3xl mx-auto md:ml-auto md:mr-0 lg:mx-auto" />
    </picture>

    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/options/pc/4.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/options/tablet/4.png') }}">
        <img src="{{ asset('images/cards/options/mobile/4.png') }}" alt="Galerie web" class="border-4 border-color-blue-sky rounded-3xl mx-auto md:mr-auto md:ml-0 lg:mx-auto" />
    </picture>

    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/options/pc/5.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/options/tablet/5.png') }}">
        <img src="{{ asset('images/cards/options/mobile/5.png') }}" alt="Impresion illimitées" class="border-4 border-color-blue-sky rounded-3xl mx-auto md:ml-auto md:mr-0 lg:mx-auto" />
    </picture>

    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/options/pc/6.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/options/tablet/6.png') }}">
        <img src="{{ asset('images/cards/options/mobile/6.png') }}" alt="Partage par email" class="border-4 border-color-blue-sky rounded-3xl mx-auto md:mr-auto md:ml-0 lg:mx-auto" />
    </picture>

    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/options/pc/7.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/options/tablet/7.png') }}">
        <img src="{{ asset('images/cards/options/mobile/7.png') }}" alt="Écran tactile large" class="border-4 border-color-blue-sky rounded-3xl mx-auto md:ml-auto md:mr-0 lg:mx-auto" />
    </picture>

    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/options/pc/8.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/options/tablet/8.png') }}">
        <img src="{{ asset('images/cards/options/mobile/8.png') }}" alt="Mode boomerang/GIF" class="border-4 border-color-blue-sky rounded-3xl mx-auto md:mr-auto md:ml-0 lg:mx-auto" />
    </picture>
</section>

<picture>
    <source media="(min-width: 1440px)" srcset="{{ asset('images/vagues/bleu/bas/pc.png') }}">
    <source media="(min-width: 768px)" srcset="{{ asset('images/vagues/bleu/bas/tablet.png') }}">
    <img src="{{ asset('images/vagues/bleu/bas/mobile.png') }}" alt="Vague bleu vers le bas" class="-mt-16 lg:-mt-36 w-full relative z-[11]" />
</picture>

<!-- Evenements -->
<section class="section_base">
    <div class="grid grid-cols-1 gap-12 lg:gap-xl md:grid-cols-2">
        <div class="flex flex-col items-center bg-custom-blue rounded-md p-4 gap-y-2">
            <a href="{{ route('mariage') }}">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/evenements/pc/1.png') }}">
                    <source media="(min-width: 768px)" srcset="{{ asset('images/evenements/tablet/1.png') }}">
                    <img src="{{ asset('images/evenements/mobile/1.png') }}" alt="Photobooth mariage" />
                </picture>
            </a>
            <h3 class="title_base text-white text-xl">Photobooth Mariage</h3>
            <a href="{{ route('mariage') }}" class="button_base font-arimo text-xs font-normal text-black bg-white hover:text-white">En savoir +</a>
        </div>
        <div class="flex flex-col items-center bg-custom-blue rounded-md p-4 gap-y-2">
            <a href="{{ route('anniversaire') }}">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/evenements/pc/2.png') }}">
                    <source media="(min-width: 768px)" srcset="{{ asset('images/evenements/tablet/2.png') }}">
                    <img src="{{ asset('images/evenements/mobile/2.png') }}" alt="Photobooth anniversaire" />
                </picture>
            </a>
            <h3 class="title_base text-white text-xl">Photobooth Anniversaire</h3>
            <a href="{{ route('anniversaire') }}" class="button_base font-arimo text-xs font-normal text-black bg-white hover:text-white">En savoir +</a>
        </div>
    </div>
    
</section>

<picture>
    <source media="(min-width: 1440px)" srcset="{{ asset('images/vagues/bleu/haut/pc.png') }}">
    <source media="(min-width: 768px)" srcset="{{ asset('images/vagues/bleu/haut/tablet.png') }}">
    <img src="{{ asset('images/vagues/bleu/haut/mobile.png') }}" alt="Vague bleu vers le haut" class="mt-16 -mb-16 lg:-mb-36 w-full" />
</picture>

<!-- Comment louer un photobooth -->
<section class="relative section_base_padding_bottom bg-color-dark">

    <div class="flex flex-col items-center justify-center lg:flex-row gap-4 md:gap-8 pb-8">
        <picture>
            <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/setting/pc.png') }}">
            <source media="(min-width: 768px)" srcset="{{ asset('images/icones/setting/tablet.png') }}">
            <img src="{{ asset('images/icones/setting/mobile.png') }}" alt="Engrenage icone" />
        </picture>
        
        <h2 class="title_base text-white uppercase font-arimo font-bold leading-7">Comment louer un photobooth ?</h2>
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

<!-- Zoom sur le photobooth -->
<section class="section_base pb-8">
    <div class="flex flex-col items-center justify-center lg:flex-row gap-4">
        <picture>
            <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/loupe/pc.png') }}">
            <source media="(min-width: 768px)" srcset="{{ asset('images/icones/loupe/mobile.png') }}">
            <img src="{{ asset('images/icones/loupe/mobile.png') }}" alt="Loupe icone" />
        </picture>
        <h2 class="title_base text-black font-league-spartan uppercase font-bold">
            <span class="block md:inline">Zoom sur </span> 
            <span class="block md:inline">le photobooth</span>
        </h2>
    </div>
    <p class="p_base">
        Un photobooth est une borne selfie interactive conçue pour capturer des moments amusants et mémorables lors d'événements tels que les mariages,
        anniversaires, fêtes d'entreprise, et bien d'autres occasions.
        Le photo box permet de prendre des photos, des gifs et des boomerangs lors d’un événement,
        et de les imprimer et les partager au format numérique.
    </p>

    <div class="flex flex-col justify-center items-center gap-lg lg:gap-xl mt-8">
        <div class="flex flex-col lg:flex-row justify-center items-center gap-xs lg:gap-sm md:w-2/3 lg:w-full">
            <picture class="flex-shrink-0">
                <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/zoom/pc/1.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/icones/zoom/tablet/1.png') }}">
                <img src="{{ asset('images/icones/zoom/mobile/1.png') }}" alt="Installation icone" />
            </picture>
    
            <div class="flex flex-col items-center lg:items-start gap-sm">
                <h3 class="title_base text-xl lg:text-title_mobile font-canva-sans font-bold">Installation</h3>
                <p class="p_base">
                    L'installation du photobooth est rapide et gérée entièrement par le technicien. 
                    Selon les conditions, cela peut prendre de 30 minutes à 1 heure. 
                    L'équipe technique s'occupe de tout, depuis le montage jusqu'aux réglages finaux, 
                    garantissant ainsi que l'appareil soit opérationnel bien avant l'arrivée de vos invités.
                </p>
            </div>
        </div>
    
        <div class="flex flex-col lg:flex-row justify-center items-center gap-xs lg:gap-sm md:w-2/3 lg:w-full">
            <picture class="flex-shrink-0">
                <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/zoom/pc/2.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/icones/zoom/tablet/2.png') }}">
                <img src="{{ asset('images/icones/zoom/mobile/2.png') }}" alt="Gestion icone" />
            </picture>
            <div class="flex flex-col items-center lg:items-start gap-sm">
                <h3 class="title_base text-xl lg:text-title_mobile font-canva-sans font-bold">Gestion sur Place</h3>
                <p class="p_base">
                    Toutes nos formules comprennent un animateur qui reste sur place pour s'assurer du bon fonctionnement de l'appareil,
                    aider les invités à utiliser le photobooth, 
                    et veiller à ce que tout le monde profite de l'expérience au maximum.
                </p>
            </div>
        </div>
        
        <div class="flex flex-col lg:flex-row justify-center items-center gap-xs lg:gap-sm md:w-2/3 lg:w-full">
            <picture class="flex-shrink-0">
                <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/zoom/pc/3.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/icones/zoom/tablet/3.png') }}">
                <img src="{{ asset('images/icones/zoom/mobile/3.png') }}" alt="Espace icone" />
            </picture>
            <div class="flex flex-col items-center lg:items-start gap-sm">
                <h3 class="title_base text-xl lg:text-title_mobile font-canva-sans font-bold">Espace</h3>
                <p class="p_base">
                    Un espace d'environ 3 mètres carrés est nécessaire pour l’installation de l'équipement,
                    mais aussi pour assurer une circulation aisée pour vos invités.
                    Pour les configurations plus élaborées ou les accessoires supplémentaires,
                    un peu plus d'espace peut être nécessaire.
                </p>
            </div>
        </div>
        
        <div class="flex flex-col lg:flex-row justify-center items-center gap-xs lg:gap-sm md:w-2/3 lg:w-full">
            <picture class="flex-shrink-0">
                <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/zoom/pc/4.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/icones/zoom/tablet/4.png') }}">
                <img src="{{ asset('images/icones/zoom/mobile/4.png') }}" alt="Expérience icone" />
            </picture>
            <div class="flex flex-col items-center lg:items-start gap-sm">
                <h3 class="title_base text-xl lg:text-title_mobile font-canva-sans font-bold">Expérience sur-mesure</h3>
                <p class="p_base">
                    On s'engage à offrir une expérience de qualité et personnalisée, 
                    garantissant que chaque moment capturé reflète la joie et l'unicité de votre célébration. 
                    Pour toute demande spéciale, veuillez nous contacter directement.
                </p>
            </div>
        </div>
        
        <div class="flex flex-col lg:flex-row justify-center items-center gap-xs lg:gap-sm md:w-2/3 lg:w-full">
            <picture class="flex-shrink-0">
                <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/zoom/pc/5.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/icones/zoom/tablet/5.png') }}">
                <img src="{{ asset('images/icones/zoom/mobile/5.png') }}" alt="Facilité icone" />
            </picture>
            <div class="flex flex-col items-center lg:items-start gap-sm">
                <h3 class="title_base text-xl lg:text-title_mobile font-canva-sans font-bold">Facilité d’utilisation</h3>
                <p class="p_base">
                    Conçus pour être accessibles à tous, nos photo box disposent d'interfaces utilisateur intuitives.
                    Les écrans tactiles facilitent la prise de photos, le choix des filtres, et l'impression ou le partage des clichés.
                    Aucune compétence technique n'est nécessaire, permettant ainsi à chaque invité, quel que soit son âge,
                    de profiter pleinement de l'expérience sans aucune aide.
                </p>
            </div>
        </div>
        
        <div class="flex flex-col lg:flex-row justify-center items-center gap-xs lg:gap-sm md:w-2/3 lg:w-full">
            <picture class="flex-shrink-0">
                <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/zoom/pc/6.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/icones/zoom/tablet/6.png') }}">
                <img src="{{ asset('images/icones/zoom/mobile/6.png') }}" alt="Fiabilité icone" />
            </picture>
            <div class="flex flex-col items-center lg:items-start gap-sm">
                <h3 class="title_base text-xl lg:text-title_mobile font-canva-sans font-bold">Fiabilité</h3>
                <p class="p_base">
                    La sécurité de vos données et la fiabilité de nos équipements sont primordiales. 
                    Nos photobooth sont régulièrement maintenus et mis à jour pour assurer un fonctionnement
                    sans faille tout au long de votre évènement. 
                </p>
            </div>
        </div>
    </div>
    
    
    <a href="{{ route('devis') }}" class="button_base mt-8">Je fais ma demande</a>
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
        <h2 class="title_base font-league-spartan text-white text-3xl md:text-title_tablet lg:text-title_pc uppercase md:max-w-[400px] lg:max-w-full">Le photobooth en quelques chiffres</h2>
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

<!-- Tableau -->
<section class="section_base_padding_bottom">
    <h2 class="title_base uppercase">Quelle est la meilleure borne ?</h2>
    <p class="p_base">
        Nous sommes fiers d’avoir à disposition 3 types de bornes photo et vidéo,
        chacune conçue pour capturer vos moments les plus précieux de manière unique et innovante.
        Face à cette diversité, choisir l'option idéale pour votre évènement peut s'avérer complexe.
        C'est pourquoi nous avons préparé un tableau comparatif détaillé, qui vous guidera dans votre 
        décision en mettant en lumière les caractéristiques spécifiques de chaque borne. 
    </p>

    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/pc/tableau.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/tablet/tableau.png') }}">
        <img src="{{ asset('images/mobile/tableau.png') }}" alt="Tableau" />
    </picture>

    <a href="{{ route('devis') }}" class="button_base mt-12">Je fais mon choix</a>
</section>

<!-- Les Avantages de louer un Photobooth pour votre soirée -->
<section class="section_base bg-color-dark">
    <div class="flex flex-col items-center justify-center px-sm md:px-md lg:px-section_mobile py-sm gap-y-sm md:gap-y-base lg:gap-y-pc border-4 border-white rounded-3xl">
        
        <div class="flex flex-col items-center justify-center lg:flex-row lg:flex-row-reverse">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/confetis/pc.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/icones/confetis/tablet.png') }}">
                <img src="{{ asset('images/icones/confetis/mobile.png') }}" alt="Confettis icone" />
            </picture>
            
            <h2 class="title_base lg:max-w-[600px]">Les Avantages de louer un Photobooth pour votre soirée</h2> 
        </div>
        
        
        <p class="p_white lg:w-[1000px]">
            Pensez à un photobooth comme à un super-héros de la fête, capable de sauver même les événements
            les plus timides d'un destin d'oubli. Cet invité de choix catapulte votre fête
            dans une dimension où le rire est roi et chaque photo, un trésor de moments hilarants. 
        </p>

        <p class="p_white lg:w-[1000px]">
            Avec un photobooth, l'ambiance monte en flèche : adieu les discussions 
            coin-cuisine et bonjour les séances photo dignes d'un tapis rouge.
            Le photobooth agit tel un aimant à bonnes ondes, attirant même les plus réservés dans son orbite de fun.
        </p>

        <a href="{{ route('devis') }}" class="lg:ml-auto button_base my-12 md:my-8">Faire un devis</a>
    </div>
</section>

<!-- Bornes -->
<section class="section_base_padding_bottom bg-color-dark relative z-[12]">
    <h2 class="title_base leading-7">Budget Photobooth : Capturez la Magie Sans Casser la Tirelire !</h2>

    <div class="flex flex-col lg:flex-row gap-20 mt-8">
        <div class="flex flex-col">
            <div class="relative w-full h-auto">
                <a href="{{ route('photobooth') }}">
                    <picture>
                        <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/bornes/base/pc/1.png') }}">
                        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/bornes/base/tablet/1.png') }}">
                        <img src="{{ asset('images/cards/bornes/base/mobile/1.png') }}" alt="Photobooth">
                    </picture>
                </a>
                
                <a href="{{ route('photobooth') }}" class="absolute bottom-[-7px] left-1/2 transform -translate-x-1/2 translate-y-1/2 bg-white text-black button_base z-10 whitespace-nowrap hover:text-white">
                    En savoir +
                </a>
            </div>
        </div>
    
        <div class="flex flex-col">
            <div class="relative w-full h-auto">
                <a href="{{ route('miroir') }}" >
                    <picture>
                        <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/bornes/base/pc/2.png') }}">
                        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/bornes/base/tablet/2.png') }}">
                        <img src="{{ asset('images/cards/bornes/base/mobile/2.png') }}" alt="Mirroir magique">
                    </picture>
                </a>
                
                <a href="{{ route('miroir') }}" class="absolute bottom-[-7px] left-1/2 transform -translate-x-1/2 translate-y-1/2 bg-white text-black button_base z-10 whitespace-nowrap hover:text-white">
                    En savoir +
                </a>
            </div>
        </div>
    
        <div class="flex flex-col">
            <div class="relative w-full h-auto">
                <a href="{{ route('360') }}">
                    <picture>
                        <source media="(min-width: 1440px)" srcset="{{ asset('images/cards/bornes/base/pc/3.png') }}">
                        <source media="(min-width: 768px)" srcset="{{ asset('images/cards/bornes/base/tablet/3.png') }}">
                        <img src="{{ asset('images/cards/bornes/base/mobile/3.png') }}" alt="360 vidéo booth">
                    </picture>
                </a>
                
                <a href="{{ route('360') }}" class="absolute bottom-[-7px] left-1/2 transform -translate-x-1/2 translate-y-1/2 bg-white text-black button_base z-10 whitespace-nowrap hover:text-white">
                    En savoir +
                </a>
            </div>
        </div>
    </div>

    <a href="{{ route('devis') }}" class="button_base mt-14 lg:mt-20">Choisir ma borne</a>
</section>

<picture>
    <source media="(min-width: 1440px)" srcset="{{ asset('images/vagues/bleu/bas/pc.png') }}">
    <source media="(min-width: 768px)" srcset="{{ asset('images/vagues/bleu/bas/tablet.png') }}">
    <img src="{{ asset('images/vagues/bleu/bas/mobile.png') }}" alt="Vague bleu vers le bas" class="-mt-16 lg:-mt-36 w-full relative z-[11]" />
</picture>

<faq :faqs="{{ json_encode([
    [
        "question" => "Est-il possible d'utiliser le photobooth en extérieur ?",
        "answer" => "Les bornes photos et vidéos sont utilisables en extérieur sous certaines conditions météorologiques. Il est recommandé d’avoir un espace couvert dédié à l’animation pour se protéger en cas de pluie.",
    ],
    [
        "question" => "Fournissez-vous des accessoires pour les photos ?",
        "answer" => "Les accessoires sont fournis dans les formules haut de gamme uniquement. Néanmoins, les accessoires restent disponibles en option pour les formules d’entrée de gamme.",
    ],
    [
        "question" => "Le photobooth est-il simple d'utilisation pour les personnes de tout âge ?",
        "answer" => "Oui, nos photobooths sont conçus pour être faciles à utiliser par des personnes de tous âges. Ils sont équipés d'instructions claires et simples, avec des écrans tactiles qui guident l'utilisateur à travers le processus de prise de photo. De plus, notre photomaton est ajustable en hauteur pour s’adapter à la tailles des enfants pour que tout le monde puisse repartir avec sa photo.",
    ],
    [
        "question" => "Jusqu'à quelle date est-il possible de réserver un photomaton ?",
        "answer" => "Vous pouvez réserver votre borne jusqu’à 48h avant la date de votre événement, sous réserve de disponibilité du modèle souhaité et du personnel. Les réservations de dernières minutes devront être réglées immédiatement. Pour les réservations qui sont faites à l’avance, un acompte de 100€ est suffisant pour bloquer la date de votre événement.",
    ],
    [
        "question" => "Nos invités peuvent-ils voir les photos numériques après l'événement ?",
        "answer" => "Oui, vous recevrez un e-mail après votre événement dans les 7 jours. Vous pourrez ensuite transmettre le lien de la galerie à vos invités par la suite.",
    ],
]) }}"></faq>

<!-- Réserver maintenant pour garantir votre date -->
<section class="section_base">
    <div class="flex flex-col items-center justify-center bg-color-dark text-white gap-y-6 lg:gap-y-12 border-color-blue-sky 
        py-6 px-8 border-4 rounded-3xl lg:rounded-[2.5rem]
        md:py-8 md:px-16
        lg:px-2 lg:py-12 lg:border-8
        w-full md:w-2/3 lg:w-8/12"
    >        
        <h3 class="text-center font-sf-pro-display text-xl md:text-mid_tablet lg:text-title_tablet">
            Réserver maintenant pour garantir votre date !
        </h3>
        <a href="{{ route('devis') }}" class="button_base">Faire un devis</a>
    </div>
</section>

<!-- Votre devis photobooth sans frais cachés -->
<section class="section_base_padding_bottom">
    <div class="flex flex-col lg:flex-row lg:flex-row-reverse justify-center items-center gap-y-xs_mobile">
        <picture>
            <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/star/pc.png') }}">
            <source media="(min-width: 768px)" srcset="{{ asset('images/icones/star/tablet.png') }}">
            <img src="{{ asset('images/icones/star/mobile.png') }}" alt="Icone validation" />
        </picture>
        <h2 class="title_base">Votre Devis Photobooth Sans Frais Cachés </h2>
    </div>
    
    <p class="p_base">
        Notre engagement envers la transparence des prix incarne notre dévouement à offrir un service exceptionnel et fiable.
        En choisissant notre entreprise, vous bénéficiez d'une clarté absolue :
        le devis fourni détaille chaque aspect de votre service sans frais cachés 
        ni additions inattendues. Nous valorisons la confiance et la satisfaction 
        de nos clients, garantissant une expérience sans équivoque où l'intégrité
         de notre tarification reflète notre promesse de qualité et de professionnalisme. 
    </p>
    <a href="{{ route('devis') }}" class="button_base mt-12">Je passe à l'action</a>
</section>

<!-- Contactez-nous pour toute demande particulière -->
<section class="section_base_padding_bottom pt-6 bg-color-dark border border-x-0 border-y-4 lg:border-y-8 border-color-blue-sky">
    <h2 class="title_base underline">Contactez-nous pour toute demande particulière</h2>

    <div class="flex flex-col md:flex-col-reverse lg:flex-row lg:flex-row-reverse items-center justify-center gap-sm md:gap-base">
        <p class="p_white lg:w-1/2">
            Votre événement est unique, et votre expérience de photomaton devrait l'être aussi.
            Partagez votre vision, votre thème et la personnalité de vos invités.
            Nous concevrons des filtres sur-mesure  qui font écho à l'ambiance de votre événement.
            Pensez à des accessoires thématiques pour une fête rugissante des années 20, ou à des hashtags
            personnalisés pour le lancement d'une marque. Nous veillerons à ce que votre photomaton s'intègre
            parfaitement à votre événement, dépassant les attentes et suscitant un véritable plaisir. 
            Vos invités ne partiront pas seulement avec des photos, ils partiront avec des histoires gravées en pixels.
        </p>
    
        <div class="flex flex-col items-center justify-center gap-sm md:gap-base lg:w-1/2">
            <div class="flex justify-center items-center gap-x-2">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/phone/pc.png') }}">
                    <source media="(min-width: 768px)" srcset="{{ asset('images/icones/phone/tablet.png') }}">
                    <img class="w-7 h-7" src="{{ asset('images/icones/phone/mobile.png') }}" alt="Icone mobile" />
                </picture>
                <p class="font-sf-pro-display text-xl md:text-mid_tablet lg:title_tablet text-white">07 84 86 71 81</p>
            </div>
        
            <div class="flex justify-center items-center gap-x-2">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/mail/pc.png') }}">
                    <source media="(min-width: 768px)" srcset="{{ asset('images/icones/mail/tablet.png') }}">
                    <img class="w-7 h-7" src="{{ asset('images/icones/mail/mobile.png') }}" alt="Icone mail" />
                </picture>
                <p class="font-sf-pro-display text-xl md:text-mid_tablet lg:title_tablet text-white">contact@soboothparis.com</p>
            </div>
        </div>
    </div>
</section>

<blog :posts='@json($articles)'></blog>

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