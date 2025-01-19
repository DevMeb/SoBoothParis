@extends('app')

@section('title', 'SoBoothParis - Photobooth')

@section('content')
<!-- Premier fond blanc -->

<!-- Location de Photobooth-->
<section class="section_base pt-[30px]">
    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/accueil/bannieres/photobooth/pc.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/accueil/bannieres/photobooth/tablet.png') }}">
        
        <img src="{{ asset('images/accueil/bannieres/photobooth/mobile.png') }}" alt="Location Photobooth bannière"/>
    </picture>
</section>

<section class="section_base_padding_bottom">

    <h1 class="title_base">Location Photobooth : Une solution parfaite pour vos événements</h1>
    <!-- <dynamic-title title="Location Photobooth"></dynamic-title> -->
    <p class="p_base">
        Vous pensez que votre soirée va déjà faire un carton ? 
        Soyons honnêtes… Sans notre photobooth location, 
        ça risque d’être une de ces soirées où chacun cherche une excuse pour filer plus tôt.
    </p>
    <p class="p_base">
        Mais imaginez vos invités éclatant de rire, se lâchant devant l’objectif
        et repartant avec des photos souvenirs qu’ils accrocheront même sur leur frigo.
        Chaque événement qui cartonne se distingue par ce petit détail inattendu qui fait la différence.
    </p>
    <p class="p_base">
        Vous hésitez encore à louer un photobooth ?
        Attention : nos dates s’arrachent ! 
        Nous avons très peu de photobooth à louer,
        alors saisissez cette opportunité avant qu’elle ne vous file entre les doigts.
    </p>
    <p class="p_base">
        Réservez l’un de nos photobooths aujourd’hui, pour garantir une expérience unique !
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

<!-- Savoir Faire -->
<section class="section_base bg-color-dark gap-y-lg">

    <h2 class="title_base">Location Photobooth Paris pour tout type d'événement</h2>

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

<!-- Photobooth -->
<section class="section_base_padding_bottom bg-color-dark gap-y-lg">
    <h2 class="title_base">Photobooth : capturez vos souvenirs en image</h2>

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
                Le Cadre Photobooth à 
        <span id="animated-text" class="title_card whitespace-nowrap px-4"> 
            <span class="letter">P</span>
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
            <span class="letter">e</span>
            <span class="letter">r</span>
        </span> 
    </h2>
    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/pc/filtre.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/tablet/filtre.png') }}">
        <img src="{{ asset('images/mobile/filtre.png') }}" alt="Filtre 4 étape"/>
    </picture>
</section>

<!-- Découvrez votre solution personnalisée -->
<section class="section_base_padding_bottom pt-0">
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
        
        <h2 class="title_base text-white uppercase font-arimo font-bold leading-7">Comment louer une borne photo booth ?</h2>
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

<!-- Zoom sur le photobooth -->
<section class="section_base pb-8">
    <div class="flex flex-col items-center justify-center lg:flex-row gap-4">
        <picture>
            <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/loupe/pc.png') }}">
            <source media="(min-width: 768px)" srcset="{{ asset('images/icones/loupe/mobile.png') }}">
            <img src="{{ asset('images/icones/loupe/mobile.png') }}" alt="Loupe icone" />
        </picture>
        <h2 class="title_base text-black font-league-spartan uppercase font-bold">
            <span class="block md:inline">Location Photobooth</span> 
            <span class="block md:inline">Pas Cher</span>
        </h2>
    </div>

    <p class="p_base">
        Des photos qui éclatent… mais pas votre budget !
        Notre location photobooth pas cher vous assure une animation qui capte
        l’instant sans vous ruiner. Que ce soit pour un mariage,
        un anniversaire ou une soirée d’entreprise, notre photobooth 
        prix mini maximise l’ambiance sans le moindre souci !
    </p>

    <p class="p_base">
        Si vous cherchez un excellent rapport qualité-prix pour la location d’un photobooth,
        vous êtes au bon endroit ! Inutile de payer plus quand vous pouvez capturer des souvenirs
        XXL à un prix photobooth ultra compétitif.
    </p>

    <p class="p_base">
        Découvrez nos prix pour la location photobooth et ajoutez une touche de fun à vos événements.
        Louer un photobooth pas cher n’a jamais été aussi simple ni aussi économique !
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

<faq :faqs="{{ json_encode([
    [
        "question" => "Quelle est la différence entre un photobooth classique et un vidéobooth 360 ?",
        "answer" => "Un <strong>photobooth classique</strong> capture des photos fixes de haute qualité avec des options 
                    d'impression instantanée, des accessoires et des cadres personnalisés. <br/><br/>

                    En revanche, le <strong>vidéobooth 360</strong> crée des vidéos captivantes avec des effets slow-motion 
                    et une perspective à 360°, offrant une expérience immersive et spectaculaire. <br/><br/>

                    Le choix dépend du type dʼexpérience que vous souhaitez offrir à vos invités : des photos 
                    mémorables ou un show vidéo interactif.",
    ],
    [
        "question" => "Peut-on choisir parmi différents formats d'impression (carré, portrait, paysage) ?",
        "answer" => "Oui, nos <strong>photobooths</strong> proposent plusieurs formats dʼimpression : carré, portrait ou paysage. <br/><br/>

                    Cela vous permet de personnaliser vos photos en fonction du style de votre événement ou des 
                    préférences de vos invités. <br/><br/>

                    Que ce soit pour un souvenir élégant ou une photo fun, nous adaptons le format à vos besoins.",
    ],
    [
        "question" => "Proposez-vous des packs d'accessoires pour différents types d'événements ?",
        "answer" => "Absolument ! Nous offrons des <strong>packs d'accessoires variés</strong> adaptés à tous les types dʼévénements. <br/><br/>

                    Que ce soit des accessoires élégants pour un mariage, amusants pour un anniversaire, ou 
                    professionnels pour une soirée dʼentreprise, chaque pack est conçu pour sublimer lʼambiance et 
                    rendre vos photos encore plus uniques et mémorables.",
    ],
    [
        "question" => "Comment assurez-vous la qualité des photos prises par vos photobooths ?",
        "answer" => "Nous utilisons des <strong>appareils photo professionnels</strong> et des <strong>imprimantes de qualité 
                    supérieure</strong> pour garantir des clichés nets et des impressions parfaites. <br/><br/>

                    De plus, chaque <strong>photobooth</strong> est équipé dʼun flash optimisé pour offrir une lumière douce et 
                    flatteuse. <br/><br/>

                    Enfin, notre logiciel ajuste automatiquement les paramètres pour un rendu impeccable à chaque prise.",
    ],
    [
        "question" => "Quels sont les avantages d'un photobooth par rapport à un photographe traditionnel ?",
        "answer" => "Le <strong>photobooth</strong> offre une <strong>animation interactive</strong> qui engage vos invités, leur permettant 
                    de poser à leur guise avec des accessoires et des décors amusants. <br/><br/>

                    Contrairement à un photographe traditionnel, il permet une <strong>personnalisation des photos</strong> 
                    (cadres, logos, thèmes) et une impression instantanée. <br/><br/>

                    De plus, il est souvent moins intrusif et donne à vos convives une liberté totale pour créer leurs 
                    propres souvenirs, tout en étant une solution <strong>économique et pratique</strong>.",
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