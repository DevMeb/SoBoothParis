@extends('app')

@section('title', 'Page d\'accueil')

@section('content')
<!-- Page 1 -->
<div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <banner-image src="{{ asset('images/accueil/location_photobooth.jpg') }}" alt="Location Photobooth Image"></banner-image>

    <!-- Section pour la location de Photobooth -->
    <section class="mt-20 flex flex-col justify-center items-center gap-10">
        <dynamic-title title="Location Photobooth"></dynamic-title>
        <dynamic-text 
            text="Préparez-vous à être flashés ! Chez So Booth Paris, nous faisons de la location de photobooth
                une véritable aventure, pas juste un clic sur un bouton. Imaginez un monde où chaque sourire, chaque grimace et
                chaque pose devient un trésor mémorable.">
        </dynamic-text>
        <dynamic-text 
            text="Que vous planifiez le mariage de l'année, une fête d'anniversaire ou une réunion de famille,
                ou une réunion de famille où même l'oncle le plus réservé se lâche, 
                notre gamme de photobooth personnalisés est là pour épicer chaque occasion. 
                Oubliez la location de photomaton classique, plongez dans l'univers So Booth Paris et 
                découvrez nos tarifs qui ne feront pas pleurer votre portefeuille.">
        </dynamic-text>
        <dynamic-text 
            text="Embarquez dans l'expérience unique du photobooth, où personnaliser votre expérience devient une partie de plaisir.
                Chaque animation photo booth est une promesse de rire, de partage et de souvenirs inoubliables, 
                faisant de chaque instant un moment d'exception.">
        </dynamic-text>
    </section>

    <!-- Bornes --> 
    <section class="flex flex-col justify-center items-center gap-10 mt-20">
        <dynamic-title title="Catalogue de Bornes Photo : Des options pour chaque occasion !"></dynamic-title>

        <div class="flex justify-center flex-wrap gap-12 mt-4">
            <card-image src="{{ asset('images/accueil/borne1.png') }}" alt="Photobooth"></card-image>
            <card-image src="{{ asset('images/accueil/borne2.png') }}" alt="Miroir Magique"></card-image>
            <card-image src="{{ asset('images/accueil/borne3.png') }}" alt="360 Vidéo Booth"></card-image>
        </div>
    </section>

    <!-- Pourquoi louer un Photobooth ? -->
    <section class="mt-20 flex flex-col justify-center items-center gap-10">
        <dynamic-title title="Pourquoi Louer un Photobooth ? Transformez Votre Soirée en Légende !"></dynamic-title>
        <dynamic-text 
            text='Envie de marquer les esprits ? La location d&apos;un photobooth catapulte votre événement de "sympa" à "spectaculaire" ! 
            C&apos;est le secret pour des photos hilarantes, des rires ininterrompus et des souvenirs qui collent aux réfrigérateurs bien après la fête.
            Avec des options infinies de personnalisation, chaque clic reflète votre style unique, rendant votre soirée absolument inoubliable.'>
        </dynamic-text>
        <dynamic-text 
            text=" Un photobooth, c'est bien plus qu'une animation : c'est une invitation à l'amusement pur, garantissant que chaque invité
            reparte avec un sourire. Prêt à faire de votre fête le nouvel incontournable ? Contactez-nous et offrez à vos convives l'expérience
            ultime qu'ils méritent. Faites le pas, osez l'exceptionnel avec un photobooth, et regardez votre événement devenir la légende de demain !">
        </dynamic-text>

        <button-mid text="Estimer mon prix"></button-mid>
    </section>
    
</div> <!-- NE PAS OUBLIER DE SUPPRIMER CETTE FERMETURE DE DIV TEMPORAIRE CAR REFACTO, ELLE SE FERME PLUS BAS -->

<!-- Page 2 -->
<div class="bg-color-dark">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Un photobooth 100% personnalisé -->
        <section class="flex flex-col justify-center items-center gap-10 mt-24 py-10 sm:py-12 lg:py-14">
            <dynamic-title title="Un Photobooth 100% Personnalisé"></dynamic-title>
            <dynamic-text
                :text-white="true"
                text="Vous rêvez d'un événement qui sort de l'ordinaire, où chaque détail reflète votre personnalité ?  
                Ne cherchez pas plus, un photobooth 100% personnalisé est exactement ce qu'il vous faut !">
            </dynamic-text>
            <dynamic-text
                :text-white="true"
                text="Chez nous, la personnalisation n'est pas juste un terme marketing : c'est une promesse. 
                Des écrans d'accueil qui accueillent vos invités par votre nom, des fonds de décor de divers motif, 
                des accessoires de tout type et un filtre personnalisé de A à Z selon vos désirs, choisis spécialement 
                pour s'aligner avec le thème de votre soirée. ">
            </dynamic-text>
            <dynamic-text
                :text-white="true"
                text="Ensemble, nous transformons chaque photobooth en une pièce maîtresse de votre événement. 
                Pourquoi se contenter d'un souvenir générique quand chaque photo peut être une extension de votre événement ?
                Que ce soit pour un mariage féérique, une fête d'anniversaire épique, ou une cérémonie, notre photobooth personnalisé
                est le moyen idéal pour marquer les esprits.">
            </dynamic-text>

            <div class="w-1/2 h-1 bg-white"></div>
                
            <div class="mt-12">
                <button-rainbow 
                    text="Faire un devis gratuitement"
                    src="{{ asset('images/accueil/icone_barre_horrizontale.png') }}"
                ></button-rainbow>
            </div>
        </section>

        <!-- Location photobooth en ile-de-france et dans les régions voisines -->
        <section class="flex flex-col justify-center items-center gap-10 mt-12 md:mt-24 py-10 sm:py-12 lg:py-14">
            <dynamic-title title="Location photobooth en Île-de-France et dans les régions voisines"></dynamic-title>
          
            <div class="flex flex-col items-center justify-center lg:flex-row lg:gap-10 sm:gap-6 w-full">
              <div class="flex-grow mb-6 lg:mb-0 lg:flex lg:items-stretch">
                <img src="{{ asset('images/accueil/idf_ia.png') }}" alt="Photobooth" class="rounded-30 h-[400px] lg:h-[600px] w-auto object-cover">
              </div>
              <div class="lg:w-1/2 flex flex-col gap-4 h-[400px] lg:h-[600px]">
                <div class="flex flex-col justify-evenly h-full">
                  <dynamic-text
                    :center="false"
                    :text-white="true"
                    text="À la recherche d'une idée brillante pour animer votre prochain événement en Île-de-France ou dans ses régions avoisinantes ?">
                  </dynamic-text>
                  <dynamic-text
                    :center="false"
                    :text-white="true"
                    text="Chez So Booth Paris, nous comprenons l'importance de chaque détail. C'est pourquoi nous offrons un service de location de photobooth flexible, clé en main et étendu, couvrant toute l'Île-de-France et au-delà, garantissant que votre événement, grand ou petit, sera mémorable.">
                  </dynamic-text>
                  <dynamic-text
                    :center="false"
                    :text-white="true"
                    text="Nos photobooths, faciles à utiliser et entièrement personnalisables, sont parfaits pour tous types d'occasions : mariages, anniversaires, cérémonies ou bar mitzvah.">
                  </dynamic-text>
                  <dynamic-text
                    :center="false"
                    :text-white="true"
                    text='Avec notre support client très réactif, organiser la location de votre photobooth est aussi simple que de dire "cheese".'>
                  </dynamic-text>
                </div>
              </div>
            </div>
        </section>
        
        <!-- Savoir Faire -->
        <section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-16 py-10 sm:py-12 lg:py-14">
            <!-- Réactivité -->
            <card-icone
                src="{{ asset('images/accueil/icone_reactivite.png') }}"
                alt="Réactivité"
                title="Réactivité" 
                text="Nous garantissons une réponse rapide aux diverses demandes des clients, dans toute
                    l'Île-de-France, en moins de 24H. Contactez-nous par téléphone pour les
                    événements de dernières minutes.">
            </card-icone>
            <!-- Services Personnalisés -->
            <card-icone
                src="{{ asset('images/accueil/icone_service.png') }}"
                alt="Services Personnalisés"
                title="Services Personnalisés" 
                text="Bénéficiez de notre expérience pour avoir 
                des conseils personnalisés sur l’emplacement
                idéal du photobooth pour faire les plus belles photos.">
            </card-icone>
            <!-- Flexibilité -->
            <card-icone
                src="{{ asset('images/accueil/icone_flexibilite.png') }}"
                alt="Flexibilité"
                title="Flexibilité" 
                text="Vous avez la possibilité de choisir les
                horaires qui vous conviennent le mieux, 
                quelque soit le jour de l'événement.">
            </card-icone>
            <!-- Transparence -->
            <card-icone 
                src="{{ asset('images/accueil/icone_transparence.png') }}"
                alt="Transparence"
                title="Transparence" 
                text="Notre politique est basée sur la transparence totale avec une tarification claire et
                sans surprises. Louer un photobooth en toute tranquillité avec notre livraison gratuite dans toute
                l'Île-de-France : votre satisfaction garantie, sans frais supplémentaires.">
            </card-icone>
            <!-- Confort -->
            <card-icone 
                src="{{ asset('images/accueil/icone_confort.png') }}"
                alt="Confort du clé en main"
                title="Confort du clé en main" 
                text="Vous bénéficiez d’une solution clé en main,
                en bénéficiant d'un service complet
                sans avoir à se soucier de l’aspect logistique.">
            </card-icone>
            <!-- Gain de temps -->
            <card-icone 
                src="{{ asset('images/accueil/icone_temps.png') }}"
                alt="Gain de temps"
                title="Gain de temps" 
                text="Votre temps est limité et précieux. Faites confiance en notre service clé
                en main en évitant multiples déplacement pour récupérer/redonner le photomaton.">
            </card-icone>
        </section>

        <!-- Location Selfie Box : Cheeeese ! -->
        <section class="flex flex-col justify-center items-center gap-10 mt-24 py-10 sm:py-12 lg:py-14">
            <dynamic-title title="Location Selfie Box : Cheeeese !"></dynamic-title>
            <dynamic-text
                :text-white="true"
                text="Saisissez chaque instant magique avec notre borne photo innovante ! 
                Fiez-vous à l'expertise de So Booth Paris, votre partenaire privilégié pour la location de photo booth,
                et injectez une triple dose de sourire dans vos événements.">
            </dynamic-text>
            <dynamic-text
                :text-white="true"
                text="Saisissez chaque instant magique avec notre borne photo innovante !
                Fiez-vous à l'expertise de So Booth Paris, votre partenaire privilégié pour la location de photo booth,
                et injectez une triple dose de sourire dans vos événements.">
            </dynamic-text>
        </section>
        
        <!-- La boite à Merveilles : Que Cache notre Photobooth -->
        <section class="flex flex-col lg:flex-row justify-between items-center mt-24 py-10 sm:py-12 lg:py-14">
            <div class="flex flex-col space-y-8 lg:w-1/3">
                <card-icone
                    :center='true'
                    :scale='true'
                    src="{{ asset('images/accueil/icone_tactile.png') }}"
                    alt="Écran Tactile"
                    title="Écran Tactile" 
                    text="Une interface ludique et intuitive qui guide vos invités à travers l'expérience 
                    photobooth avec la facilité d'un glissement de doigt.">
                </card-icone>

                <card-icone
                    :center='true'
                    :scale='true'
                    src="{{ asset('images/accueil/icone_filtre.png') }}"
                    alt="Filtre Personnalisé"
                    title="Filtre Personnalisé" 
                    text="Customiser votre contour photo selon vos désirs pour que chaque cliché se transforme en véritables oeuvres d'art.">
                </card-icone>

                <card-icone
                    :center='true'
                    :scale='true'
                    src="{{ asset('images/accueil/icone_galerie.png') }}"
                    alt="Galerie Web"
                    title="Galerie Web" 
                    text="La caverne d'Ali Baba numérique, où les rires et les sourires de votre soirée sont conservés pour l'éternité.">
                </card-icone>

                <card-icone
                    :center='true'
                    :scale='true'
                    src="{{ asset('images/accueil/icone_flash.png') }}"
                    alt="Flash"
                    title="Flash" 
                    text="Souriez, vous êtes Flashé ! Capturez le bonheur plus vite que l'éclair.">
                </card-icone>
            </div>
            <div class="my-12 lg:my-0 lg:w-1/3 h-full">
                <img src="{{ asset('images/accueil/photobooth.png') }}" alt="Photobooth" class="rounded-lg h-full w-auto">
            </div>
            <div class="flex flex-col space-y-8 lg:w-1/3">
                <card-icone
                    :center='true'
                    :scale='true'
                    src="{{ asset('images/accueil/icone_photo.png') }}"
                    alt="Photo Haute Définition"
                    title="Photo Haute Définition" 
                    text="Les tirages photos sont tellement nettes, que vous pourriez vous demander si vos invités n'ont pas été secrètement recrutés par des agences de mannequins.">
                </card-icone>
                
                <card-icone
                    :center='true'
                    :scale='true'
                    src="{{ asset('images/accueil/icone_impression.png') }}"
                    alt="Impression Instantanée Illimitée"
                    title="Impression Instantanée Illimitée" 
                    text="Imaginez une fête où les photos ne s'épuisent jamais, comme une fontaine magique de souvenirs qui imprime à l'infini.">
                </card-icone>
                
                <card-icone
                    :center='true'
                    :scale='true'
                    src="{{ asset('images/accueil/icone_mode.png') }}"
                    alt="Mode Boomerang et GIF"
                    title="Mode Boomerang et GIF" 
                    text="Pour ceux qui aiment voir leurs amis faire la même grimace, encore et encore.">
                </card-icone>

                <card-icone
                    :center='true'
                    :scale='true'
                    src="{{ asset('images/accueil/icone_partage.png') }}"
                    alt="Partage par Email"
                    title="Partage par Email" 
                    text="Vos souvenirs livrés plus vite qu'un éclair dans votre espace email.">
                </card-icone>
            </div>
        </section>
    </div>
</div>

<!-- Page 3 -->
<div class="h-[800px] bg-no-repeat bg-contain bg-center flex flex-col items-center justify-start" style="background-image: url('{{ asset('images/accueil/filtre_etapes.png') }}');">
    <!-- Filtre 4 étapes -->
    <section class="flex justify-start my-14 px-2 w-full sm:w-11/12">
        <h2 class=" text-2xl sm:text-3xl font-bold text-color-blue-sky">
            Votre filtre 
            <span class="bg-color-dark rounded p-1"> personnalisé </span> <br> <span class="pl-20"> en 4 étapes </span>
        </h2>
    </section>

    <section class="grid grid-cols-3 md:gap-y-8 gap-y-0 px-2 w-full md:w-10/12 lg:w-8/12">
        <div class="flex justify-start">
            <div class="text-left">
                <h3 class="font-sf-pro-display font-bold text-color-end text-lg sm:text-xl">ÉTAPE 1</h3>
                <p class="font-coolvetica font-semibold text-color-end text-base sm:text-lg">Définir le format</p>
                <p class="font-catamaran font-thin text-color-black text-sm sm:text-base">Choisir le format de votre cadre photo parmi ceux proposés.</p>
            </div>
        </div>
        <div class="h-0 w-0"></div>
        <div class="h-0 w-0"></div>
        <div class="h-0 w-0"></div>
        <div class="h-0 w-0"></div>
        <div class="flex justify-start">
            <div class="text-left">
                <h3 class="font-bold text-color-blue-light text-lg sm:text-xl">ÉTAPE 2</h3>
                <p class="font-coolvetica font-semibold text-color-blue-light text-base sm:text-lg">Personnalisation du filtre</p>
                <p class="font-catamaran font-thin text-color-black text-sm sm:text-base">Personnaliser la couleur et le design de votre contour photo selon vos envies.</p>
            </div>
        </div>
        <div class="flex justify-start">
            <div class="text-left">
                <h3 class="font-bold text-color-purple text-lg sm:text-xl">ÉTAPE 3</h3>
                <p class="font-coolvetica font-semibold text-color-purple text-base sm:text-lg">Customisation</p>
                <p class="font-catamaran font-thin text-color-black text-sm sm:text-base">Envoyer les éléments du texte personnalisé pour la création du filtre.</p>
            </div>
        </div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div class="flex justify-start">
            <div class="text-left">
                <h3 class="font-bold text-color-blue-sky text-lg sm:text-xl">ÉTAPE 4</h3>
                <p class="font-coolvetica font-semibold text-color-blue-sky text-base sm:text-lg">Validation</p>
                <p class="font-catamaran font-thin text-color-black text-sm sm:text-base">Votre filtre est prêt pour le jour J.</p>
            </div>
        </div>
    </section>
</div>

<section class="flex justify-center container mx-auto px-4 sm:px-6 lg:px-8">
    <card-border
        src="{{ asset('images/accueil/icone_etoile.png') }}"
        :icone="true"
        alt="Icone étoiles"
        title="Découvrez votre solution personnalisée"
    >
    </card-border>
</section>

<section class="container mx-auto px-4 sm:px-6 lg:px-8 flex flex-col items-center gap-y-12 mt-12">
    <h2 class="text-2xl sm:text-3xl font-bold text-color-blue-sky">
      Des formats de cadre photos
      <span class="bg-color-dark rounded p-1"> variés </span>
    </h2>
    
    <!-- Cadres -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-12 lg:gap-16 justify-items-center items-center mx-4 mb-16">
        <div class="flex flex-col items-center justify-start h-full">
            <h4 class="font-catamaran text-custom-blue font-semibold">Bandelette</h4>
            <img src="{{ asset('images/accueil/cadre1.png') }}" alt="Bandelette" class="w-44 h-auto object-contain shadow-custom">
        </div>

        <div class="flex flex-col justify-center items-center h-full gap-8">
            <div class="flex flex-col items-center justify-center w-full">
                <h4 class="font-catamaran text-custom-blue font-semibold">Paysage</h4>
                <img src="{{ asset('images/accueil/cadre2.png') }}" alt="Paysage" class="w-60 md:w-72 lg:w-80 h-auto object-contain shadow-custom ">
            </div>

            <div class="flex flex-col items-center justify-center w-full">
                <h4 class="font-catamaran text-custom-blue font-semibold">Paysage 3 Photos Horizontale</h4>

                <img src="{{ asset('images/accueil/cadre3.png') }}" alt="Paysage 3 Photos Vertical" class="w-60 md:w-72 lg:w-80 h-auto object-contain shadow-custom">
            </div>
        </div>

        <div class="flex flex-col items-center justify-center h-full">
            <h4 class="font-catamaran text-custom-blue font-semibold">Paysage 3 Photos Vertical</h4>

            <img src="{{ asset('images/accueil/cadre4.png') }}" alt="Paysage 3 Photos Horizontal" class="w-80 md:w-96 lg:w-[28rem] h-auto object-contain shadow-custom">
        </div>

        <div class="flex flex-col items-center justify-center h-full">
            <h4 class="font-catamaran text-custom-blue font-semibold">Portrait</h4>

            <img src="{{ asset('images/accueil/cadre5.png') }}" alt="Portrait" class="w-80 h-auto object-cover shadow-custom">
        </div>
    </div>
    
    <!-- Section a revoir -->
    <button-mid text="Estimer mon prix" :big="true" :shadow="false"></button-mid>

    <section class="flex flex-col justify-center items-center gap-10 mt-12 md:mt-24 py-10 sm:py-12 lg:py-14">
        <dynamic-title title="Location photobooth en Île-de-France et dans les régions voisines"></dynamic-title>
      
        <div class="flex flex-col items-center justify-center lg:flex-row lg:gap-10 sm:gap-6 w-full">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-10">
              <div class="relative">
                <img src="{{ asset('images/rotate/4.jpg') }}" alt="Cadre 1" class="object-cover h-[15rem] sm:h-[14rem] md:h-[20rem] w-auto shadow-lg transform rotate-[-12deg] z-10">
              </div>
              <div class="relative lg:translate-y-[-3rem]">
                <img src="{{ asset('images/accueil/photomaton2.png') }}" alt="Cadre 2" class="object-cover h-[15rem] sm:h-[14rem] md:h-[20rem] w-auto shadow-lg transform -rotate-[2deg] z-0">
              </div>
              <div class="relative lg:translate-y-[-6rem]">
                <img src="{{ asset('images/rotate/5.jpg') }}" alt="Cadre 3" class="object-cover h-[15rem] sm:h-[14rem] md:h-[20rem] w-auto shadow-lg transform rotate-[5deg] z-20">
              </div>
            </div>          
          <div class="lg:w-1/2 flex flex-col gap-4 h-[400px] lg:h-[600px]">
            <div class="flex flex-col justify-evenly h-full text-left">
              <dynamic-text
                :center="false"
                text="Qui a dit que les cadres étaient réservés aux musées ? 
                Avec nos contours photo personnalisés, 
               chaque photo devient une œuvre d'art... où vous êtes la star !">
              </dynamic-text>
              <dynamic-text
                :center="false"
                text="Chez So Booth Paris, vous avez la possibilité entre choisir un filtre
                dans une base de donnée comprenant plus de 500 filtres ou bien nous vous laissons
                le luxe de pouvoir réaliser un filtre 100% sur-mesure en fonction de vos besoins. ">
              </dynamic-text>
              <dynamic-text
                :center="false"
                text="Votre histoire mérite son propre cadre, et nous sommes là pour le dessiner... 
                    avec un peu de paillettes ! Vos évènements ne méritent-ils pas ce petit plus qui les rend éternels ?">
              </dynamic-text>
              <dynamic-text
                :center="false"
                text='Avec notre support client très réactif, organiser la location de votre photobooth est aussi simple que de dire "cheese".'>
              </dynamic-text>
            </div>
          </div>
        </div>

        <dynamic-title title="Notre gamme de toiles de fond qualitatif"></dynamic-title>

        <div class="flex flex-col items-center justify-center lg:flex-row lg:gap-10 sm:gap-6 w-full">

            <div class="lg:w-1/2 flex flex-col gap-4 h-[400px] lg:h-[600px]">
                <div class="flex flex-col justify-evenly h-full text-left">
                  <dynamic-text
                    :center="false"
                    text="Qui a dit que les cadres étaient réservés aux musées ? 
                    Avec nos contours photo personnalisés, 
                   chaque photo devient une œuvre d'art... où vous êtes la star !">
                  </dynamic-text>
                  <dynamic-text
                    :center="false"
                    text="Chez So Booth Paris, vous avez la possibilité entre choisir un filtre
                    dans une base de donnée comprenant plus de 500 filtres ou bien nous vous laissons
                    le luxe de pouvoir réaliser un filtre 100% sur-mesure en fonction de vos besoins. ">
                  </dynamic-text>
                  <dynamic-text
                    :center="false"
                    text="Votre histoire mérite son propre cadre, et nous sommes là pour le dessiner... 
                        avec un peu de paillettes ! Vos évènements ne méritent-ils pas ce petit plus qui les rend éternels ?">
                  </dynamic-text>
                  <dynamic-text
                    :center="false"
                    text='Avec notre support client très réactif, organiser la location de votre photobooth est aussi simple que de dire "cheese".'>
                  </dynamic-text>
                </div>
            </div>

            <div class="flex-grow mb-6 lg:mb-0 lg:flex lg:items-stretch">
                <video class="h-[25rem] md:h-[35rem] w-full" autoplay loop muted>
                    <source src="{{ asset('images/accueil/gif.mp4') }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
        <!-- Section a revoir -->
    </section>
</section>

<!-- Bornes -->
<!-- 
        <div class="flex flex-col justify-center items-center gap-10 mt-12">
            <h2 class="text-center text-color-button text-[25px] sm:text-[35px] font-bold">Catalogue de Bornes Photo : Des options pour chaque occasion !</h2>
            <div class="flex justify-center flex-wrap gap-24 mt-4">
                <div class="cursor-pointer relative rounded-[25px] shadow-lg border-8 border-[#00AC9F] w-full sm:w-80 h-[40rem] transition-transform transform hover:scale-105">
                    <div class="w-[70%] absolute top-[-30px] left-1/2 transform -translate-x-1/2 bg-white text-[#000000] font-arimo font-bold px-2 py-1 rounded-[25px] border-4 border-[#00AC9F] flex items-center gap-2">
                        <img src="{{ asset('images/accueil/icone_borne1.png') }}" alt="Icon" class="w-12 h-12">
                        Recommandé
                    </div>
                    <img class="w-full h-full rounded-[15px]" src="{{ asset('images/accueil/borne1.png') }}" alt="Photobooth">
                    <div class="flex justify-center mt-4 mb-2">
                        <button class="bg-gradient-to-r from-color-end to-color-start text-white px-4 py-2 rounded-[8px] font-coolvetica font-bold">Voir la borne ></button>
                    </div>
                </div>
                <div class="cursor-pointer relative rounded-[25px] shadow-lg border-8 border-[#00AC9F] w-full sm:w-80 h-[40rem] transition-transform transform hover:scale-105">
                    <img class="w-full h-full rounded-[15px]" src="{{ asset('images/accueil/borne2.png') }}" alt="Miroir Magique">
                    <div class="flex justify-center mt-4 mb-2">
                        <button class="bg-gradient-to-r from-color-end to-color-start text-white px-4 py-2 rounded-[8px] font-coolvetica font-bold">Voir la borne ></button>
                    </div>
                </div>
                <div class="cursor-pointer relative rounded-[25px] shadow border-8 border-[#00AC9F] w-full sm:w-80 h-[40rem] transition-transform transform hover:scale-105">
                    <img class="w-full h-full rounded-[15px]" src="{{ asset('images/accueil/borne3.png') }}" alt="360 Vidéo Booth">
                    <div class="flex justify-center mt-4 mb-2">
                        <button class="bg-gradient-to-r from-color-end to-color-start text-white px-4 py-2 rounded-[8px] font-coolvetica font-bold">Voir la borne ></button>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-12 flex flex-col justify-center items-center gap-10 mt-12">
            <h2 class="text-center text-color-button text-[25px] sm:text-[35px] font-bold">Pourquoi Louer un Photobooth ? Transformez Votre Soirée en Légende !</h2>
            <div class="font-coolvetica font-bold text-center text-[17px] text-[#070B0E] leading-5 px-4 sm:px-8 lg:px-16">
                <p>
                    Envie de marquer les esprits ? La location d'un photobooth catapulte votre événement de "sympa" à "spectaculaire" ! C'est le secret pour des photos hilarantes, des rires ininterrompus et des souvenirs qui collent aux réfrigérateurs bien après la fête. Avec des options infinies de personnalisation, chaque clic reflète votre style unique, rendant votre soirée absolument inoubliable.
                </p>
                <br>
                <p> Un photobooth, c'est bien plus qu'une animation : c'est une invitation à l'amusement pur, garantissant que chaque invité reparte avec un sourire. Prêt à faire de votre fête le nouvel incontournable ? Contactez-nous et offrez à vos convives l'expérience ultime qu'ils méritent. Faites le pas, osez l'exceptionnel avec un photobooth, et regardez votre événement devenir la légende de demain !
                </p>
            </div>

            <button type="button" class="mt-8 mb-8 rounded-full bg-color-button px-4 py-2 text-base font-semibold text-white shadow-sm">Estimer mon prix</button>
        </div>
    </div>
-->
    <!-- Fond bleu -->
<!--
    <div class="bg-gradient-to-r from-color-start to-color-end p-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-12 flex flex-col justify-center items-center gap-10 mt-12">
                <h2 class="text-center text-color-button text-[25px] sm:text-[35px] font-bold">Un Photobooth 100% Personnalisé</h2>
                <div class="font-coolvetica font-bold text-center text-[17px] text-white leading-5 px-4 sm:px-8 lg:px-16">
                    <p>
                        Vous rêvez d'un événement qui sort de l'ordinaire, où chaque détail reflète votre personnalité ?  Ne cherchez pas plus, un photobooth 100% personnalisé est exactement ce qu'il vous faut ! 
                    </p>
                    <br>
                    <p>Chez nous, la personnalisation n'est pas juste un terme marketing : c'est une promesse. Des écrans d'accueil qui accueillent vos invités par votre nom, des fonds de décor de divers motif, des accessoires de tout type et un filtre personnalisé de A à Z selon vos désirs, choisis spécialement pour s'aligner avec le thème de votre soirée. 
                    </p>
                    <br>
                    <p>Ensemble, nous transformons chaque photobooth en une pièce maîtresse de votre événement. Pourquoi se contenter d'un souvenir générique quand chaque photo peut être une extension de votre événement ? Que ce soit pour un mariage féérique, une fête d'anniversaire épique, ou une cérémonie, notre photobooth personnalisé est le moyen idéal pour marquer les esprits.
                    </p>
                </div>
            </div>
-->

            <!-- Barre horizontale -->
<!--
            <div class="flex justify-center items-center mt-12">
                <div class="w-1/4 h-1 bg-white"></div>
            </div>

            <div class="flex justify-center items-center mt-20 mb-52">
                <div class="relative flex items-center">
                    <button class="shadow-[-12px_7px_25px_1px_#9C23DD,0px_16px_16px_0px_#00C2FF] relative bg-gradient-to-r from-color-start-button to-color-end-button text-white font-bold py-4 px-8 rounded shadow-lg">Faire un devis gratuitement</button>
                    <img src="{{ asset('images/accueil/icone_barre_horrizontale.png') }}" alt="Icon" class="absolute w-56 h-56 -top-32 -left-36"> 
                </div>
            </div>

            <div class="mb-12 flex flex-col justify-center items-center gap-10 mt-12">
                <h2 class="text-center text-color-button text-[25px] sm:text-[35px] font-bold">Location photobooth en ile-de-france et dans les régions voisines</h2>
                <div class="flex flex-col lg:flex-row items-center lg:justify-between sm:gap-4">
                    <div class="mb-8 lg:mb-0 flex justify-center lg:w-1/2">
                        <img src="{{ asset('images/accueil/idf_ia.png') }}" alt="Photobooth" class="rounded-[35px] shadow-lg h-[400px] lg:h-[600px] w-auto">
                    </div>
                    <div class="lg:w-1/2 font-coolvetica font-bold text-white text-[18px] px-4 lg:px-0">
                        <p class="mb-4">À la recherche d'une idée brillante pour animer votre prochain événement en Île-de-France ou dans ses régions avoisinantes ?</p>
                        <p class="mb-4">Chez So Booth Paris, nous comprenons l'importance de chaque détail. C'est pourquoi nous offrons un service de location de photobooth flexible, clé en main et étendu, couvrant toute l'Île-de-France et au-delà, garantissant que votre événement, grand ou petit, sera mémorable.</p>
                        <p class="mb-4">Nos photobooths, faciles à utiliser et entièrement personnalisables, sont parfaits pour tous types d'occasions : mariages, anniversaires, cérémonies ou bar mitzvah.</p>
                        <p class="mb-4">Vous nommez l'événement, nous y ajoutons la vie !</p>
                        <p class="mb-4">Avec notre support client très réactif, organiser la location de votre photobooth est aussi simple que de dire "cheese".</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 font-coolvetica font-bold text-white">
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('images/accueil/icone_reactivite.png') }}" alt="Réactivité" class="h-28">
                        <div>
                            <h3 class="mb-2 text-[20px]">Réactivité</h3>
                            <p class="font-catamaran text-[15px]">Nous garantissons une réponse rapide aux diverses demandes des clients, dans toute l'Île-de-France, en moins de 24H. Contactez-nous par téléphone pour les événements de dernières minutes.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('images/accueil/icone_service.png') }}" alt="Services Personnalisés" class="h-28">
                        <div>
                            <h3 class="mb-2 text-[20px]">Services Personnalisés</h3>
                            <p class="font-catamaran text-[15px]">Bénéficiez de notre expérience pour avoir des conseils personnalisés sur l'emplacement idéal du photobooth pour faire les plus belles photos.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('images/accueil/icone_flexibilite.png') }}" alt="Flexibilité" class="h-28">
                        <div>
                            <h3 class="mb-2 text-[20px]">Flexibilité</h3>
                            <p class="font-catamaran text-[15px]">Vous avez la possibilité de choisir les horaires qui vous conviennent le mieux, quelque soit le jour de l'événement.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('images/accueil/icone_transparence.png') }}" alt="Transparance" class="h-28">
                        <div>
                            <h3 class="mb-2 text-[20px]">Transparence</h3>
                            <p class="font-catamaran text-[15px]">Notre politique est basée sur la transparence totale avec une tarification claire et sans surprises. Louer un photobooth en toute tranquillité avec notre livraison gratuite dans toute l'Île-de-France : votre satisfaction garantie, sans frais supplémentaires.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('images/accueil/icone_confort.png') }}" alt="Confort du clé en main" class="h-28">
                        <div>
                            <h3 class="mb-2 text-[20px]">Confort du clé en main</h3>
                            <p class="font-catamaran text-[15px]">Vous bénéficiez d'une solution clé en main, en bénéficiant d'un service complet sans avoir à se soucier de l'aspect logistique.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('images/accueil/icone_temps.png') }}" alt="Gain de temps" class="h-28">
                        <div>
                            <h3 class="mb-2 text-[20px]">Gain de temps</h3>
                            <p class="font-catamaran text-[15px]">Votre temps est limité et précieux. Faites confiance en notre service clé en main en évitant multiples déplacements pour récupérer/redonner le photomaton.</p>
                        </div>
                    </div>
                </div>

                <div class="mb-12 flex flex-col justify-center items-center gap-10 mt-12">
                    <h2 class="text-center text-color-button text-[25px] sm:text-[35px] font-bold">Location Selfie Box : Cheeeese ! </h2>
                    <div class="font-coolvetica font-bold text-center text-[17px] text-white leading-5 px-4 sm:px-8 lg:px-16">
                        <p>
                            Saisissez chaque instant magique avec notre borne photo innovante ! Fiez-vous à l'expertise de So Booth Paris, votre partenaire privilégié pour la location de photo booth, et injectez une triple dose de sourire dans vos événements. 
                        </p>
                        <br>
                        <p>Saisissez chaque instant magique avec notre borne photo innovante ! Fiez-vous à l'expertise de So Booth Paris, votre partenaire privilégié pour la location de photo booth, et injectez une triple dose de sourire dans vos événements. 
                        </p>
                    </div>
                </div>
            </div>

            <h2 class="text-center text-3xl font-bold mb-12 text-teal-400">La Boîte à Merveilles : Que Cache notre Photobooth?</h2>
            <div class="flex flex-col lg:flex-row justify-between items-center font-coolvetica font-bold text-white">
                <div class="flex flex-col space-y-8 lg:w-1/3">
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('images/accueil/icone_tactile.png') }}" alt="Écran Tactile" class="h-28">
                        <div>
                            <h3 class="mb-2 text-[20px]">Écran Tactile</h3>
                            <p class="font-catamaran text-[15px]">Une interface ludique et intuitive qui guide vos invités à travers l'expérience photobooth avec la facilité d'un glissement de doigt.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('images/accueil/icone_filtre.png') }}" alt="Filtre Personnalisé" class="h-28">
                        <div>
                            <h3 class="mb-2 text-[20px]">Filtre Personnalisé</h3>
                            <p class="font-catamaran text-[15px]">Customiser votre contour photo selon vos désirs pour que chaque cliché se transforme en véritables oeuvres d'art.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('images/accueil/icone_galerie.png') }}" alt="Galerie Web" class="h-28">
                        <div>
                            <h3 class="mb-2 text-[20px]">Galerie Web</h3>
                            <p class="font-catamaran text-[15px]">La caverne d'Ali Baba numérique, où les rires et les sourires de votre soirée sont conservés pour l'éternité.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('images/accueil/icone_flash.png') }}" alt="Flash" class="h-28">
                        <div>
                            <h3 class="mb-2 text-[20px]">Flash</h3>
                            <p class="font-catamaran text-[15px]">Souriez, vous êtes Flashé ! Capturez le bonheur plus vite que l'éclair.</p>
                        </div>
                    </div>
                </div>
                <div class="my-12 lg:my-0 lg:w-1/3 flex justify-center">
                    <img src="{{ asset('images/accueil/photobooth.png') }}" alt="Photobooth" class="rounded-lg h-96 w-auto">
                </div>
                <div class="flex flex-col space-y-8 lg:w-1/3">
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('images/accueil/icone_photo.png') }}" alt="Photo Haute Définition" class="h-28">
                        <div>
                            <h3 class="mb-2 text-[20px]">Photo Haute Définition</h3>
                            <p class="font-catamaran text-[15px]">Les tirages photos sont tellement nettes, que vous pourriez vous demander si vos invités n'ont pas été secrètement recrutés par des agences de mannequins.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('images/accueil/icone_impression.png') }}" alt="Impression Instantanée Illimitée" class="h-28">
                        <div>
                            <h3 class="mb-2 text-[20px]">Impression Instantanée Illimitée</h3>
                            <p class="font-catamaran text-[15px]">Imaginez une fête où les photos ne s'épuisent jamais, comme une fontaine magique de souvenirs qui imprime à l'infini.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('images/accueil/icone_mode.png') }}" alt="Mode Boomerang et GIF" class="h-28">
                        <div>
                            <h3 class="mb-2 text-[20px]">Mode Boomerang et GIF</h3>
                            <p class="font-catamaran text-[15px]">Pour ceux qui aiment voir leurs amis faire la même grimace, encore et encore.</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4">
                        <img src="{{ asset('images/accueil/icone_partage.png') }}" alt="Partage par Email" class="h-28">
                        <div>
                            <h3 class="mb-2 text-[20px]">Partage par Email</h3>
                            <p class="font-catamaran text-[15px]">Vos souvenirs livrés plus vite qu'un éclair dans votre espace email.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
-->

<!--
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">

        <div class="h-[800px] relative bg-no-repeat bg-contain bg-small-custom-x md:bg-custom-x" style="background-image: url('{{ asset('images/accueil/filtre_etapes.png') }}');">
            <h2 class="text-left text-3xl font-bold pt-12 pb-12 pl-12 text-[#00AC9F]">Votre filtre <span class="bg-[#003B54] rounded p-1"> personnalisé </span> <br> <span class="pl-20"> en 4 étapes </span></h2>

            <div class="grid grid-cols-1 gap-12 w-[95%] md:w-[90%] lg:w-[80%] xl:w-[75%] mx-auto">
                <div class="flex justify-left pl-2 md:justify-start lg:ml-28 xl:ml-44">
                    <div class="text-left leading-4 min-w-64">
                        <h3 class="font-bold text-[#003B54] text-[22px]">ÉTAPE 1</h3>
                        <p class="font-coolvetica font-semibold text-[#003B54] text-[18px] pt-1">Définir le format</p>
                        <p class="font-catamaran font-thin text-[#070B0E] text-[15px] pt-2">Choisir le format de votre cadre <br> photo parmi ceux proposés.</p>
                    </div>
                </div>
                <div class="flex justify-left pl-2 md:justify-end lg:mr-18">
                    <div class="text-left leading-4 min-w-64">
                        <h3 class="font-bold text-[#0085FC] text-[22px]">ÉTAPE 2</h3>
                        <p class="font-coolvetica font-semibold text-[#0085FC] text-[18px] pt-1">Personnalisation du filtre</p>
                        <p class="font-catamaran font-thin text-[#070B0E] text-[15px] pt-2">Personnaliser la couleur et le design <br>
                            de votre contour photo selon vos <br> envies.</p>
                    </div>
                </div>
                <div class="flex justify-left pl-2 md:justify-start lg:ml-28 xl:ml-40">
                    <div class="text-left leading-4 min-w-64">
                        <h3 class="font-bold text-[#AA2AAE] text-[22px]">ÉTAPE 3</h3>
                        <p class="font-coolvetica font-semibold text-[#AA2AAE] text-[18px] pt-1">Customisation</p>
                        <p class="font-catamaran font-thin text-[#070B0E] text-[15px] pt-2">Envoyer les éléments du texte <br> 
                            personnalisé pour la création du filtre.</p>
                    </div>
                </div>
                <div class="flex justify-left pl-2 md:justify-end lg:mr-18">
                    <div class="text-left leading-4 min-w-64">
                        <h3 class="font-bold text-[#00AC9F] text-[22px]">ÉTAPE 4</h3>
                        <p class="font-coolvetica font-semibold text-[#00AC9F] text-[18px] pt-1">Validation</p>
                        <p class="font-catamaran font-thin text-[#070B0E] text-[15px] pt-2">Votre filtre est prêt pour le jour J.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-center px-4">
            <div class="w-full md:w-[75%] lg:w-[50%] h-auto md:h-[300px] bg-[#00283D] text-white border-8 border-[#00AC9F] font-bold py-4 px-4 md:px-8 rounded-[50px] flex flex-col items-center justify-center text-center">
                <div class="flex flex-col md:flex-row items-center justify-center space-y-4 md:space-y-0 md:space-x-4">
                    <p class="text-[20px] md:text-[30px]">Découvrez votre solution personnalisée</p>
                    <img src="{{ asset('images/accueil/icone_etoile.png') }}" alt="Icon" class="h-16 md:h-28">
                </div>
                <button type="button" class="mt-8 mb-4 md:mb-8 rounded-full bg-color-button px-4 md:px-6 py-2 md:py-4 text-base font-semibold text-white shadow-sm">Je fais ma demande</button>
            </div>
        </div>
    -->
        <!-- Cadres --> 
<!--
        <div class="mb-12 flex flex-col justify-center items-center gap-10 mt-12">
            <h2 class="text-center text-3xl font-bold text-[#00AC9F] mb-12">Des formats de cadre photo <span class="bg-[#003B54] rounded p-1">variés</span></h2>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-12 lg:gap-16 justify-items-center items-center mx-4 mb-16">
                <div class="relative flex flex-col items-center justify-start mb-8 md:mb-0 h-full">
                    <div class="absolute top-0 w-full text-center font-catamaran text-[#003B54] font-semibold px-2 py-1 leading-none">
                        Bandelette
                    </div>
                    <img src="{{ asset('images/accueil/cadre1.png') }}" alt="Bandelette" class="w-60 h-auto object-contain shadow-custom mt-6 md:mt-8 lg:mt-10">
                </div>
            
                <div class="relative flex flex-col justify-between items-center mb-8 md:mb-0 h-full">
                    <div class="relative flex items-center justify-center w-full">
                        <div class="absolute top-0 w-full text-center font-catamaran text-[#003B54] font-semibold px-2 py-1 leading-none">
                            Paysage
                        </div>
                        <img src="{{ asset('images/accueil/cadre2.png') }}" alt="Paysage" class="w-60 md:w-72 lg:w-80 h-auto object-contain shadow-custom mt-6 md:mt-8 lg:mt-10">
                    </div>
            
                    <div class="relative flex items-center justify-center w-full">
                        <div class="absolute top-0 w-full text-center font-catamaran text-[#003B54] font-semibold px-2 py-1 leading-none">
                            Paysage 3 Photos <br> Horizontale
                        </div>
                        <img src="{{ asset('images/accueil/cadre3.png') }}" alt="Paysage 3 Photos Vertical" class="w-60 md:w-72 lg:w-80 h-auto object-contain shadow-custom mt-6 md:mt-8 lg:mt-10">
                    </div>
                </div>
            
                <div class="relative flex flex-col items-center justify-center mb-8 md:mb-0 h-full">
                    <div class="w-full text-center font-catamaran text-[#003B54] font-semibold px-2 py-1 leading-none mb-2">
                        Paysage 3 Photos Horizontal
                    </div>
                    <img src="{{ asset('images/accueil/cadre4.png') }}" alt="Paysage 3 Photos Horizontal" class="w-80 md:w-96 lg:w-[28rem] h-auto object-contain shadow-custom">
                </div>
            
                <div class="relative flex flex-col items-center justify-start mb-8 md:mb-0 h-full">
                    <div class="w-full text-center font-catamaran text-[#003B54] font-semibold px-2 py-1 leading-none mb-2">
                        Portrait
                    </div>
                    <img src="{{ asset('images/accueil/cadre5.png') }}" alt="Portrait" class="w-auto h-full object-cover shadow-custom">
                </div>
            </div>

            <button type="button" class="mt-8 mb-4 md:mb-8 rounded-full bg-color-button px-4 md:px-6 py-2 md:py-4 text-base font-semibold text-white shadow-sm">Estimer mon prix</button>
        </div>
-->
        <!-- Photomaton -->
<!--
        <div class="mb-12 flex flex-col justify-center items-center gap-10 mt-12">
            <h2 class="text-center text-color-button text-[25px] sm:text-[35px] font-bold">L’art de Personnaliser votre Photomaton</h2>
            <div class="flex flex-col lg:flex-row items-center lg:items-center justify-between gap-8">
                <div class="flex flex-wrap items-center justify-center gap-4 px-2">
                    <img src="{{ asset('images/rotate/4.jpg') }}" alt="Cadre 1" class="h-[15rem] sm:h-[14rem] md:h-[20rem] w-auto shadow-lg transform rotate-[-12deg]">
                    <img src="{{ asset('images/accueil/photomaton2.png') }}" alt="Cadre 2" class="h-[15rem] sm:h-[14rem] md:h-[20rem] w-auto shadow-lg transform -rotate-[2deg] -ml-4">
                    <img src="{{ asset('images/rotate/5.jpg') }}" alt="Cadre 3" class="h-[15rem] sm:h-[14rem] md:h-[20rem] w-auto shadow-lg transform rotate-[5deg] -ml-4">
                </div>
                <div class="font-coolvetica font-bold text-center lg:text-left text-[17px] text-[#070B0E] leading-5 px-2 sm:px-4 lg:px-8 max-w-2xl text-justify">
                    <p>Qui a dit que les cadres étaient réservés aux musées ? Avec nos contours photo personnalisés, chaque photo devient une œuvre d'art... où vous êtes la star !</p>
                    <br>
                    <p>Chez So Booth Paris, vous avez la possibilité entre choisir un filtre dans une base de donnée comprenant plus de 500 filtres ou bien nous vous laissons le luxe de pouvoir réaliser un filtre 100% sur-mesure en fonction de vos besoins.</p>
                    <br>
                    <p>Votre histoire mérite son propre cadre, et nous sommes là pour le dessiner... avec un peu de paillettes ! Vos évènements ne méritent-ils pas ce petit plus qui les rend éternels ?</p>
                </div>
            </div>
        </div>
-->

        <!-- GIF -->
<!--
        <div class="mb-12 flex flex-col justify-center items-center gap-10 mt-12 px-4">
            <h2 class="text-center text-color-button text-[25px] sm:text-[35px] font-bold">Notre gamme de toiles de fond qualitatives</h2>
            <div class="flex flex-col lg:flex-row items-center lg:items-center justify-between gap-8 w-full">
                
                <div class="font-coolvetica font-bold text-center lg:text-left text-[17px] text-[#070B0E] leading-5 w-full lg:w-1/2 text-justify">
                    <p>Nous avons une vaste sélection de toiles de fond pour convenir à tous les styles d’évènements. Du bois vintage à l’art déco crème en passant par les décors florales, nous avons tout !</p>
                    <br>
                    <p>Avec des dimensions généreuses de 2m40 par 2m40, nos backdrops créent un espace captivant qui invite à l'immersion. Que ce soit pour un mariage, un anniversaire, ou un évènement professionnel, ils offrent un arrière-plan idéal qui sublime chaque photo et chaque instant.</p>
                    <br>
                    <p>Chacun de nos toiles de fond sont fabriqués à partir de matériaux qualitatif, garantissant un rendu visuel époustouflant. La richesse des textures et la précision des détails feront de chaque photo une œuvre d'art.</p>
                    <br>
                    <p>Si vous êtes à la recherche d’un design totalement sur mesure, faites-le nous savoir et nous pouvons réaliser cela pour un supplément.</p>
                </div>
        
                <div class="flex flex-wrap items-center justify-center gap-4 w-full lg:w-1/2">
                    <video class="h-[15rem] sm:h-[14rem] md:h-[25rem] w-full" autoplay loop muted>
                        <source src="{{ asset('images/accueil/gif.mp4') }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>
        </div>
        
        <div class="mt-12 mb-12 flex flex-col justify-center items-center gap-10">
            <h2 class="text-center text-color-button text-[25px] sm:text-[35px] font-bold">360 Vidéo Booth : Soyez la Star à 360°</h2>
            <div class="text-center text-[17px] leading-6 px-4 sm:px-8 lg:px-16">
                <p>Le photobooth 360 réinvente l'éclat de chaque fête. Imaginez-vous au centre d'une tornade de joie, où chaque éclat de rire et mouvement est capté sous une pluie d'angles. Ici, pas besoin d'être un acrobate pour faire le show : notre caméra tourne autour de vous, faisant de chaque geste une scène digne d'un film d'action, mais avec plus de paillettes et moins d'explosions. Notre setup complet, doté d'une cabine géante, crée un univers où chaque vidéo est un chef-d'œuvre lumineux. Soyez prêts à devenir la star virale, sous un ciel de LEDs, où la qualité rencontre le spectacle pour une expérience inoubliable.</p>
            </div>
        </div>
--->
        <!-- VIDEOS -->
<!--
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
    </div>
-->
    <!-- Banniere 360 -->
    <!--
    <div class="w-screen h-[400px] relative bg-no-repeat bg-cover bg-center" style="background-image: url('{{ asset('images/accueil/banniere_360.png') }}');">
        <div class="absolute inset-0 bg-black bg-opacity-50 flex flex-col justify-center items-start px-4 lg:px-16">
            <h2 class="text-left text-white text-[25px] sm:text-[35px] font-bold">Réservez votre expérience 360° dès maintenant</h2>

            <div class="w-full max-w-6xl mb-12 flex flex-col lg:flex-row justify-start items-start gap-6 mt-12">
                <div class="w-full lg:w-2/3 flex flex-col items-end text-left font-coolvetica text-justify">
                    <p class="font-coolvetica font-bold text-[17px] text-white leading-6">
                        Ne ratez pas l'opportunité de rendre votre fête inoubliable avec la dernière des animations tendances du moment. Réservez dès maintenant et préparez-vous à revivre vos moments joyeux encore et encore.
                    </p>
                    <div class="flex justify-start mt-12 gap-10 font-semibold">
                        <button class="bg-[#00AC9F] text-white px-3 py-2 rounded-full shadow-lg hover:bg-[#009688] transition duration-300">En savoir +</button>
                        <button class="bg-[#00AC9F] text-white px-3 py-2 rounded-full shadow-lg hover:bg-[#009688] transition duration-300">Faire un devis</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
-->
    <!-- Carroussel -->
<!--
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 -mt-12">
        <div class="relative overflow-hidden">
            <div class="flex transition-transform duration-300 ease-in-out" >
                <div class="fleche-gauche flex justify-center items-center cursor-pointer">
                    <img src="{{ asset('images/accueil/diapo_fleche_gauche.png') }}" alt="Flèche gauche" class="w-12 h-12 sm:w-16 sm:h-16 md:w-auto md:h-[20rem] object-contain">
                </div>

                <div class="flex space-x-4" id="carousel">
                    <div id="1" class="vignette flex justify-center items-center cursor-pointer">
                        <img src="{{ asset('images/accueil/diapo_filtre.png') }}" alt="Filtre Personnalisé" class="object-contain w-full h-auto rounded-[20px] border-4 border-[#003B54]">
                    </div>

                    <div id="2" class="vignette flex justify-center items-center cursor-pointer">
                        <img src="{{ asset('images/accueil/diapo_slowmotion.png') }}" alt="Slowmotion" class="object-contain w-full h-auto rounded-[20px] border-4 border-[#003B54]">
                    </div>

                    <div id="3" class="vignette flex justify-center items-center cursor-pointer">
                        <img src="{{ asset('images/accueil/diapo_galerie.png') }}" alt="Galerie Web" class="object-contain w-full h-auto rounded-[20px] border-4 border-[#003B54]">
                    </div>

                    <div id="4" class="vignette flex justify-center items-center cursor-pointer">
                        <img src="{{ asset('images/accueil/diapo_partage.png') }}" alt="Partage des vidéos" class="object-contain w-full h-auto rounded-[20px] border-4 border-[#003B54]">
                    </div>

                    <div id="5" class="vignette hidden flex justify-center items-center cursor-pointer">
                        <img src="{{ asset('images/accueil/diapo_eclairage.png') }}" alt="Image 5" class="object-contain w-full h-auto rounded-[20px] border-4 border-[#003B54]">
                    </div>

                    <div id="6" class="vignette hidden flex justify-center items-center cursor-pointer">
                        <img src="{{ asset('images/accueil/diapo_video.png') }}" alt="Image 6" class="object-contain w-full h-auto rounded-[20px] border-4 border-[#003B54]">
                    </div>
                </div>

                <div class="fleche-droite flex justify-center items-center cursor-pointer">
                    <img src="{{ asset('images/accueil/diapo_fleche_droite.png') }}" alt="Flèche droite" class="w-12 h-12 sm:w-16 sm:h-16 md:w-auto md:h-[20rem] object-contain">
                </div>
            </div>
        </div>

        <div class="flex justify-center items-center mt-6">
            <img src="{{ asset('images/accueil/diapo_main.png') }}" alt="Icône main" class="w-12 h-12 sm:w-16 sm:h-16 md:w-32 md:h-32">
        </div>
    </div>

    -->


    <!-- Fond bleu -->
<!-- 
    <div class="bg-gradient-to-r from-color-start to-color-end p-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-center text-white text-[25px] sm:text-[35px] font-bold">Un Photobooth 100% Personnalisé</h2>
        
            <div class="mb-12 flex flex-col lg:flex-row justify-center items-center gap-6 mt-12 px-4">
                <div class="w-full lg:w-2/3 flex justify-center">
                    <img src="{{ asset('images/accueil/mirroir_magique.png') }}" alt="Mirror" class="h-[30rem] object-contain w-auto">
                </div>
        
                <div class="w-full lg:w-2/3 flex flex-col items-center lg:items-end text-center lg:text-left font-coolvetica text-justify">
                    <p class="font-coolvetica font-bold text-[17px] text-white leading-6">
                        Découvrez le Miroir Magique, l'invité surprise qui va pimenter vos mariages et anniversaires ! Plus qu'un simple photobooth, c'est le photographe de soirée dont vous ne saviez pas que vous aviez besoin, alliant style élégant et technologie avant-gardiste avec son écran miroir de 43 pouces. Souriez, posez, et laissez le Miroir Magique capturer vos moments les plus fous avec une touche d'humour.
                    </p>
                    <div class="flex justify-center lg:justify-start mt-4 gap-10 font-bold">
                        <button class="bg-[#00AC9F] text-white px-3 py-2 rounded-full shadow-lg hover:bg-[#009688] transition duration-300">En savoir +</button>
                        <button class="bg-[#00AC9F] text-white px-3 py-2 rounded-full shadow-lg hover:bg-[#009688] transition duration-300">Faire un devis</button>
                    </div>
                </div>
            </div>
        </div>
    -->
        <!-- Grid Mirroir -->
        <!--
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8 py-8">
            <div class="relative p-4 bg-white rounded-[20px] border-4 border-[#00AC9F] max-h-[14rem]">
                <img src="{{ asset('images/accueil/grid_photo.png') }}" alt="Photo Haute Définition" class="h-auto object-contain w-full mb-4">
            </div>
            <div class="relative p-4 bg-white rounded-[20px] border-4 border-[#00AC9F] max-h-[14rem]">
                <img src="{{ asset('images/accueil/grid_filtre.png') }}" alt="Filtre Personnalisé" class="h-auto object-contain w-full mb-4">
            </div>
            <div class="relative p-4 bg-white rounded-[20px] border-4 border-[#00AC9F] max-h-[14rem]">
                <img src="{{ asset('images/accueil/grid_impression.png') }}" alt="Impression Illimitées" class="h-auto object-contain w-full mb-4">
            </div>
            <div class="relative p-4 bg-white rounded-[20px] border-4 border-[#00AC9F] max-h-[14rem]">
                <img src="{{ asset('images/accueil/grid_ecran.png') }}" alt="Écran Tactile Large" class="h-auto object-contain w-full mb-4">
            </div>
            <div class="relative p-4 bg-white rounded-[20px] border-4 border-[#00AC9F] max-h-[14rem]">
                <img src="{{ asset('images/accueil/grid_flash.png') }}" alt="Flash Professionnel" class="h-auto object-contain w-full mb-4">
            </div>
            <div class="relative p-4 bg-white rounded-[20px] border-4 border-[#00AC9F] max-h-[14rem]">
                <img src="{{ asset('images/accueil/grid_galerie.png') }}" alt="Galerie Web" class="h-auto object-contain w-full mb-4">
            </div>
            <div class="relative p-4 bg-white rounded-[20px] border-4 border-[#00AC9F] max-h-[14rem]">
                <img src="{{ asset('images/accueil/grid_partage.png') }}" alt="Partage par Email" class="h-auto object-contain w-full mb-4">
            </div>
            <div class="relative p-4 bg-white rounded-[20px] border-4 border-[#00AC9F] max-h-[14rem]">
                <img src="{{ asset('images/accueil/grid_mode.png') }}" alt="Mode Boomerang/GIF" class="h-auto object-contain w-full mb-4">
            </div>
        </div>

    </div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 mb-12">
        <ul role="list" class="h-auto mt-20 grid grid-cols-1 sm:grid-cols-2 gap-8 lg:gap-24 justify-center items-center">
            <li class="relative bg-custom-blue rounded-lg flex flex-col items-center pt-4 pb-4 p-2 gap-2 w-[90%] sm:w-[80%] lg:w-[75%] xl:w-[70%] h-[500px] mr-auto ml-auto lg:ml-auto lg:mr-0">
                <div class="group aspect-w-16 aspect-h-9 block w-full overflow-hidden rounded-lg bg-gray-100 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100 h-[82%]">
                    <img src="{{ asset('images/evenements/1.jpg') }}" alt="Your Company" class="pointer-events-none object-cover group-hover:opacity-75 w-full h-full" />
                </div>
                <h2 class="text-[25px] font-bold text-[#F2F2F2]">Photobooth Mariage</h2>
                <button type="button" class="rounded-full bg-white px-4 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">En savoir +</button>
            </li>
            <li class="relative bg-custom-blue rounded-lg flex flex-col items-center pt-4 pb-4 p-2 gap-2 w-[90%] sm:w-[80%] lg:w-[75%] xl:w-[70%] h-[500px] mr-auto ml-auto lg:mr-auto lg:ml-0">
                <div class="group aspect-w-16 aspect-h-9 block w-full overflow-hidden rounded-lg bg-gray-100 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100 h-[82%]">
                    <img src="{{ asset('images/evenements/2.jpg') }}" alt="Your Company" class="pointer-events-none object-cover group-hover:opacity-75 w-full h-full" />
                </div>
                <h2 class="text-[25px] font-bold text-[#F2F2F2]">Photobooth Anniversaire</h2>
                <button type="button" class="rounded-full bg-white px-4 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">En savoir +</button>
            </li>
        </ul>
    </div>
-->
    <!-- COMMENT LOUER UN PHOTOBOOTH -->
    <!--
    <div class="bg-gradient-to-r from-color-start to-color-end p-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 -mt-12">
            <div class="flex flex-col md:flex-row justify-center items-center space-y-4 md:space-y-0 md:space-x-8">
                <img src="{{ asset('images/accueil/location_icone_1.png') }}" alt="Cadre 1" class="scale-125 h-[15rem] sm:h-[14rem] md:h-[20rem] w-auto">
                <div class="flex flex-col justify-center items-center font-league-spartan uppercase text-white font-bold text-center space-y-2">
                    <h3 class="text-[1.25rem] sm:text-[2rem] md:text-[3rem]">Comment louer un</h3>
                    <h3 class="text-[2rem] sm:text-[4rem] md:text-[6rem]">Photobooth ?</h3>
                </div>
            </div>

            
        </div>
    </div>

    <div class="space-y-12 bg-gradient-to-r from-color-start to-color-end">
        <div class="flex flex-col lg:flex-row items-center bg-white rounded-l-[60px] p-8 shadow-lg ml-auto w-[80%] sm:w-[60%]">
            <img src="{{ asset('images/accueil/location_etape1.png') }}" alt="Estimation du prix" class="scale-[2.25] w-32 h-32 sm:w-40 sm:h-40 lg:w-48 lg:h-48 object-contain">
            <div class="lg:ml-8 mt-4 lg:mt-0 flex flex-col justify-center">
                <h3 class="bg-[#00283d] text-white rounded-full px-4 py-2 text-center font-bold inline-block whitespace-nowrap">Etape 1 : Estimation du prix</h3>
                <p class="font-catamaran mt-4 text-black">
                    Remplissez les informations pour obtenir un devis personnalisé. 
                    Notre équipe reste à votre disposition par email ou téléphone pour pouvoir vous guider.
                </p>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row justify-end items-center bg-white rounded-r-[60px] p-8 shadow-lg mr-auto w-[80%] sm:w-[60%]">
            <div class="lg:ml-8 mt-4 lg:mt-0 flex flex-col justify-center">
                <h3 class="bg-[#00283d] text-white rounded-full px-4 py-2 text-center font-bold inline-block whitespace-nowrap">Etape 2 : Validation du Devis</h3>
                <p class="font-catamaran mt-4 text-black">
                    La validation du devis se fait en signant le contrat de location >et en laissant un acompte de 100€
                    pour pouvoir bloquer la réservation.
                </p>
            </div>
            <img src="{{ asset('images/accueil/location_etape2.png') }}" alt="Estimation du prix" class="scale-[1.75] w-32 h-32 sm:w-40 sm:h-40 lg:w-48 lg:h-48 object-contain">
        </div>

        <div class="flex flex-col lg:flex-row items-center bg-white rounded-l-[60px] p-8 shadow-lg ml-auto w-[80%] sm:w-[60%]">
            <img src="{{ asset('images/accueil/location_etape3.png') }}" alt="Estimation du prix" class="scale-[2.25] w-32 h-32 sm:w-40 sm:h-40 lg:w-48 lg:h-48 object-contain">
            <div class="lg:ml-8 mt-4 lg:mt-0 flex flex-col justify-center">
                <h3 class="bg-[#00283d] text-white rounded-full px-4 py-2 text-center font-bold inline-block whitespace-nowrap">Etape 3 : Personnalisation du Filtre</h3>
                <p class="font-catamaran mt-4 text-black">
                    Vous avez la possibilité entre choisir un filtre dans une base de donnée comprenant plus de 500 filtres 
                    ou bien nous vous laissons le luxe de pouvoir réaliser un filtre 100% sur-mesure en fonction de vos besoins.
                </p>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row justify-end items-center bg-white rounded-r-[60px] p-8 shadow-lg mr-auto w-[80%] sm:w-[60%]">
            <div class="lg:ml-8 mt-4 lg:mt-0 flex flex-col justify-center">
                <h3 class="bg-[#00283d] text-white rounded-full px-4 py-2 text-center font-bold inline-block whitespace-nowrap">Etape 4 : Organisation Logistique</h3>
                <p class="font-catamaran mt-4 text-black">
                    Un membre de l’équipe prendra contact avec vous pour pouvoir organiser 
                    les détails logistiques de la meilleure des manières en fonction de vos besoins.
                </p>
            </div>
            <img src="{{ asset('images/accueil/location_etape4.png') }}" alt="Estimation du prix" class="scale-[2.75] w-32 h-32 sm:w-40 sm:h-40 lg:w-48 lg:h-48 object-contain">
        </div>

        <div class="flex flex-col lg:flex-row items-center bg-white rounded-l-[60px] p-8 shadow-lg ml-auto w-[80%] sm:w-[60%]">
            <img src="{{ asset('images/accueil/location_etape5.png') }}" alt="Estimation du prix" class="scale-[2.25] w-32 h-32 sm:w-40 sm:h-40 lg:w-48 lg:h-48 object-contain">
            <div class="lg:ml-8 mt-4 lg:mt-0 flex flex-col justify-center">
                <h3 class="bg-[#00283d] text-white rounded-full px-4 py-2 text-center font-bold inline-block whitespace-nowrap">Etape 5 : Amusez-vous le jour J</h3>
                <p class="font-catamaran mt-4 text-black">
                    Vous pouvez désormais profiter de votre photobooth pour repartir avec des moments inoubliables. <br>
                    Ayez l’esprit tranquille, un technicien sera présent pour veiller au bon déroulement durant votre évènement.
                </p>
            </div>
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 mb-12 flex justify-center">
            <button type="button" class="mt-8 mb-4 md:mb-8 rounded-full bg-color-button px-4 md:px-6 py-2 md:py-4 text-base font-semibold text-white shadow-sm">Je fais ma demande</button>
        </div>
    </div>
-->
    <!-- Zoom sur photobooth -->
<!--
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 my-12">
        <div class="flex flex-col md:flex-row justify-center items-center space-y-4 md:space-y-0 md:space-x-8">
            <img src="{{ asset('images/accueil/zoom_1.png') }}" alt="Cadre 1" class="scale-[1.5] sm:scale-[2.25] h-[10rem] sm:h-[14rem] md:h-[20rem] w-auto">
            <div class="flex flex-col justify-center items-center font-league-spartan uppercase text-black font-bold text-center space-y-2">
                <h3 class="text-[1rem] sm:text-[2rem] md:text-[3rem]">Zoom sur</h3>
                <h3 class="text-[1.5rem] sm:text-[2.5rem] md:text-[4rem]">le photobooth</h3>
            </div>
        </div>

        <div class="flex justify-center items-center px-4 sm:px-12 md:px-24">
            <p class="font-coolvetica text-black font-bold text-sm sm:text-base md:text-lg lg:text-xl text-center">
                Un photobooth est une borne selfie interactive conçue pour capturer des moments amusants 
                et mémorables lors d'événements tels que les mariages, anniversaires, fêtes d'entreprise, 
                et bien d'autres occasions. Le photo box permet de prendre des photos, des gifs et des boomerangs lors d’un événement,
                et de les imprimer et les partager au format numérique.
            </p>
        </div>

        <div class="flex flex-col space-y-4">
            <div class="flex flex-col lg:flex-row justify-center items-center lg:space-x-4 space-y-4 lg:space-y-0">
                <img src="{{ asset('images/accueil/zoom_2.png') }}" alt="Cadre 1" class="scale-[1.5] sm:scale-[2.25] h-[10rem] sm:h-[14rem] md:h-[20rem] w-auto">
                <div class="flex flex-col text-center lg:text-left">
                    <h3 class="font-canva-sans font-bold text-2xl lg:text-3xl text-[#00ac9f]">Installation</h3>
                    <p class="font-catamaran text-lg lg:text-xl text-[#070b0e]">
                        L'installation du photobooth est rapide et gérée entièrement par le technicien. 
                        Selon les conditions, cela peut prendre de 30 minutes à 1 heure. 
                        L'équipe technique s'occupe de tout, depuis le montage jusqu'aux réglages finaux,
                        garantissant ainsi que l'appareil soit opérationnel bien avant l'arrivée de vos invités.
                    </p>
                </div>
            </div>
        
            <div class="flex flex-col lg:flex-row justify-center items-center lg:space-x-4 space-y-4 lg:space-y-0">
                <div class="flex flex-col text-center lg:text-left">
                    <h3 class="font-canva-sans font-bold text-2xl lg:text-3xl text-[#00ac9f]">Gestion sur Place</h3>
                    <p class="font-catamaran text-lg lg:text-xl text-[#070b0e]">
                        Toutes nos formules comprennent un animateur qui reste sur place pour s'assurer
                        du bon fonctionnement de l'appareil, aider les invités à utiliser le photobooth,
                        et veiller à ce que tout le monde profite de l'expérience au maximum.
                    </p>
                </div>
                <img src="{{ asset('images/accueil/zoom_3.png') }}" alt="Cadre 1" class="scale-[1.5] sm:scale-[2.25] h-[10rem] sm:h-[14rem] md:h-[20rem] w-auto">
            </div>
        
            <div class="flex flex-col lg:flex-row justify-center items-center lg:space-x-4 space-y-4 lg:space-y-0">
                <img src="{{ asset('images/accueil/zoom_4.png') }}" alt="Cadre 1" class="scale-[1.5] sm:scale-[2.25] h-[10rem] sm:h-[14rem] md:h-[20rem] w-auto">
                <div class="flex flex-col text-center lg:text-left">
                    <h3 class="font-canva-sans font-bold text-2xl lg:text-3xl text-[#00ac9f]">Espace</h3>
                    <p class="font-catamaran text-lg lg:text-xl text-[#070b0e]">
                        Un espace d'environ 3 mètres carrés est nécessaire pour l’installation de l'équipement,
                        mais aussi pour assurer une circulation aisée pour vos invités. Pour les configurations 
                        plus élaborées ou les accessoires supplémentaires, un peu plus d'espace peut être nécessaire.
                    </p>
                </div>
            </div>
        
            <div class="flex flex-col lg:flex-row justify-center items-center lg:space-x-4 space-y-4 lg:space-y-0">
                <div class="flex flex-col text-center lg:text-left">
                    <h3 class="font-canva-sans font-bold text-2xl lg:text-3xl text-[#00ac9f]">Expérience sur-mesure</h3>
                    <p class="font-catamaran text-lg lg:text-xl text-[#070b0e]">
                        On s'engage à offrir une expérience de qualité et personnalisée, garantissant que chaque moment
                        capturé reflète la joie et l'unicité de votre célébration. Pour toute demande spéciale,
                        veuillez nous contacter directement.
                    </p>
                </div>
                <img src="{{ asset('images/accueil/zoom_5.png') }}" alt="Cadre 1" class="scale-[1.5] sm:scale-[2.25] h-[10rem] sm:h-[14rem] md:h-[20rem] w-auto">
            </div>
        
            <div class="flex flex-col lg:flex-row justify-center items-center lg:space-x-4 space-y-4 lg:space-y-0">
                <img src="{{ asset('images/accueil/zoom_6.png') }}" alt="Cadre 1" class="scale-[1.5] sm:scale-[2.25] h-[10rem] sm:h-[14rem] md:h-[20rem] w-auto">
                <div class="flex flex-col text-center lg:text-left">
                    <h3 class="font-canva-sans font-bold text-2xl lg:text-3xl text-[#00ac9f]">Facilité d’utilisation</h3>
                    <p class="font-catamaran text-lg lg:text-xl text-[#070b0e]">
                        Conçus pour être accessibles à tous, nos photo box disposent d'interfaces utilisateur intuitives.
                        Les écrans tactiles facilitent la prise de photos, le choix des filtres,
                        et l'impression ou le partage des clichés. Aucune compétence technique n'est nécessaire,
                        permettant ainsi à chaque invité, quel que soit son âge, de profiter pleinement 
                        de l'expérience sans aucune aide.
                    </p>
                </div>
            </div>
        
            <div class="flex flex-col lg:flex-row justify-center items-center lg:space-x-4 space-y-4 lg:space-y-0">
                <div class="flex flex-col text-center lg:text-left">
                    <h3 class="font-canva-sans font-bold text-2xl lg:text-3xl text-[#00ac9f]">Fiabilité</h3>
                    <p class="font-catamaran text-lg lg:text-xl text-[#070b0e]">
                        Conçus pour être accessibles à tous, nos photo box disposent d'interfaces utilisateur intuitives.
                        Les écrans tactiles facilitent la prise de photos, le choix des filtres,
                        et l'impression ou le partage des clichés. Aucune compétence technique n'est nécessaire,
                        permettant ainsi à chaque invité, quel que soit son âge, de profiter pleinement 
                        de l'expérience sans aucune aide.
                    </p>
                </div>
                <img src="{{ asset('images/accueil/zoom_6.png') }}" alt="Cadre 1" class="scale-[1.5] sm:scale-[2.25] h-[10rem] sm:h-[14rem] md:h-[20rem] w-auto">
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 mb-12 flex justify-center">
        <button type="button" class="mt-8 mb-4 md:mb-8 rounded-full bg-color-button px-4 md:px-6 py-2 md:py-4 text-base font-semibold text-white shadow-sm">Je fais ma demande</button>
    </div>

    <avis></avis>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 mb-12 flex justify-end">
        <button type="button" class="mt-8 mb-4 md:mb-8 rounded-full bg-color-button px-4 md:px-6 py-2 md:py-4 text-base font-semibold text-white shadow-sm">Faire un devis</button>
    </div>
-->
    <!-- Le photobooth en quelques chiffres -->
    <!--
    <div class="w-full flex flex-col">
        <div class="flex justify-center items-center bg-[#00ac9f] p-24">
            <h1 class="uppercase font-league-spartan text-white font-bold text-md sm:text-2xl md:text-3xl lg:text-5xl whitespace-nowrap">Le photobooth en quelques chiffres</h1>
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col md:flex-row justify-evenly items-center font-bold space-y-8 md:space-y-0">
                <div class="flex flex-col justify-center items-center space-y-2">
                    <img src="{{ asset('images/accueil/stat_1.png') }}" alt="Stat 1" class="scale-[1.5] sm:scale-[2] h-[10rem] sm:h-[14rem] md:h-[16rem] w-auto">
                    <h3 class="font-canva-sans text-[#00ac9f] text-[20px] md:text-[25px]">Évènements Servis</h3>
                    <p class="font-anton text-[#00283d] text-[40px] md:text-[50px]">45</p>
                </div>
                <div class="flex flex-col justify-center items-center space-y-2">
                    <img src="{{ asset('images/accueil/stat_2.png') }}" alt="Stat 1" class="scale-[1.5] sm:scale-[2] h-[10rem] sm:h-[14rem] md:h-[16rem] w-auto">
                    <h3 class="font-canva-sans text-[#00ac9f] text-[20px] md:text-[25px]">Photo Capturé</h3>
                    <p class="font-anton text-[#00283d] text-[40px] md:text-[50px]">13 500</p>
                </div>
                <div class="flex flex-col justify-center items-center space-y-2">
                    <img src="{{ asset('images/accueil/stat_3.png') }}" alt="Stat 1" class="scale-[1.5] sm:scale-[2] h-[10rem] sm:h-[14rem] md:h-[16rem] w-auto">
                    <h3 class="font-canva-sans text-[#00ac9f] text-[20px] md:text-[25px]">Nombre de sourire</h3>
                    <p class="font-anton text-[#00283d] text-[40px] md:text-[50px]">40 500</p>
                </div>
            </div>
        </div>


        <div class="bg-[#00283d] flex flex-col justify-center items-center"> 
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8  p-4 sm:p-8 lg:p-24">
                <div class="flex flex-col items-center gap-4 sm:gap-8">
                    <h3 class="text-center text-white font-bold mt-4 font-sf-pro-display text-[20px] sm:text-[25px] lg:text-[30px]">MARIAGES</h3>
                    <div class="relative w-64 h-64 sm:w-80 sm:h-80 lg:w-96 lg:h-96">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle cx="50%" cy="50%" r="45%" stroke-width="6%" stroke="#d3d3d3" fill="none"></circle>
                            <circle cx="50%" cy="50%" r="45%" stroke-width="6%" stroke="#00AC9F" fill="none" class="progress-circle" data-percentage="70" stroke-linecap="round"></circle>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center text-[40px] sm:text-[60px] lg:text-[80px] font-bold text-white">70%</div>
                    </div>
                    <p class="font-hk-grotesk font-bold text-center text-white mt-2 text-[12px] sm:text-[14px] lg:text-[15px] max-w-xs">70% des mariages incluent désormais une forme d'animation interactive, le photobooth étant l'option la plus populaire.</p>
                </div>
            
                <div class="flex flex-col items-center gap-4 sm:gap-8">
                    <h3 class="text-center text-white font-bold mt-4 font-sf-pro-display text-[20px] sm:text-[25px] lg:text-[30px]">UTILISATION</h3>
                    <div class="relative w-64 h-64 sm:w-80 sm:h-80 lg:w-96 lg:h-96">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle cx="50%" cy="50%" r="45%" stroke-width="8%" stroke="#d3d3d3" fill="none"></circle>
                            <circle cx="50%" cy="50%" r="45%" stroke-width="8%" stroke="#00AC9F" fill="none" class="progress-circle" data-percentage="80" stroke-linecap="round"></circle>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center text-[40px] sm:text-[60px] lg:text-[80px] font-bold text-white">80%</div>
                    </div>
                    <p class="text-center font-bold text-white mt-2 text-[12px] sm:text-[14px] lg:text-[15px] max-w-xs">80% des invités interagissent au moins une fois avec le photobooth pendant l'événement.</p>
                </div>
            
                <div class="flex flex-col items-center gap-4 sm:gap-8">
                    <h3 class="text-center text-white font-bold mt-4 font-sf-pro-display text-[20px] sm:text-[25px] lg:text-[30px]">PHOTOBOOTH PERSONNALISÉ</h3>
                    <div class="relative w-64 h-64 sm:w-80 sm:h-80 lg:w-96 lg:h-96">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle cx="50%" cy="50%" r="45%" stroke-width="10%" stroke="#d3d3d3" fill="none"></circle>
                            <circle cx="50%" cy="50%" r="45%" stroke-width="10%" stroke="#00AC9F" fill="none" class="progress-circle" data-percentage="90" stroke-linecap="round"></circle>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center text-[40px] sm:text-[60px] lg:text-[80px] font-bold text-white">90%</div>
                    </div>
                    <p class="text-center font-bold text-white mt-2 text-[12px] sm:text-[14px] lg:text-[15px] max-w-xs">90% des mariés qui ont opté pour un photobooth personnalisé estiment que cela a ajouté une touche unique à leur réception.</p>
                </div>    
            </div>
            <button type="button" class="mt-8 mb-4 md:mb-8 rounded-full bg-color-button px-4 md:px-6 py-2 md:py-4 text-base font-semibold text-white shadow-sm">Je fais ma demande</button>            
        </div>
                    
    </div>
-->
    <!-- Tableau --> 
<!--
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 mb-12 flex flex-col gap-24 justify-center items-center mt-24">
        <h1 class="font-league-spartan font-bold text-[#00ac9f] text-xl sm:text-2xl lg:text-[50px] mb-4 ">Quelle est la meilleure borne ?</h1>
        <p class="font-coolvetica text-[#070b0e] text-sm sm:text-base lg:text-lg leading-relaxed mb-4 text-center font-bold">
            Nous sommes fiers d’avoir à disposition 3 types de bornes photo et vidéo,
            chacune conçue pour capturer vos moments les plus précieux de manière unique et innovante.
            Face à cette diversité, choisir l'option idéale pour votre évènement peut s'avérer complexe.
            C'est pourquoi nous avons préparé un tableau comparatif détaillé, qui vous guidera dans votre décision 
            en mettant en lumière les caractéristiques spécifiques de chaque borne. 
        </p>
        <div class="overflow-x-auto">
            <img src="{{ asset('images/accueil/tableau.png') }}" alt="Tableau" class="max-w-screen-lg mx-auto h-auto">
        </div>

        <button type="button" class="mt-8 mb-4 md:mb-8 rounded-full bg-color-button px-4 md:px-6 py-2 md:py-4 text-base font-semibold text-white shadow-sm">Je fais mon choix</button>
    </div>
-->
    <!-- Les avantages -->
<!-- 
    <div class="space-y-12 bg-[#00283d]">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-24 justify-center items-center mt-24">
            <div class="relative flex flex-col lg:flex-row m-20 pb-12 p-6 min-h-[350px] rounded-[30px] border-4 border-white justify-center lg:justify-between items-center gap-8">
                <img class="h-32 w-auto lg:h-52" src="{{ asset('images/icones/bullseye_3d.png') }}" alt="Icone cible" />
                <div class="flex flex-col justify-center text-left gap-4 text-white flex-1">
                    <h2 class="text-[20px] lg:text-[25px] font-bold text-[#00ac9f]">Les Avantages de louer un Photobooth pour votre soirée </h2>
                    <p class="text-[16px] lg:text-[18px]">
                        Pensez à un photobooth comme à un super-héros de la fête, capable de sauver même les événements 
                        les plus timides d'un destin d'oubli. Cet invité de choix catapulte votre fête dans une 
                        dimension où le rire est roi et chaque photo, un trésor de moments hilarants. 
                    </p>
                    <p class="text-[16px] lg:text-[18px]">
                        Avec un photobooth, l'ambiance monte en flèche : adieu les discussions coin-cuisine et 
                        bonjour les séances photo dignes d'un tapis rouge. Le photobooth agit tel un aimant à 
                        bonnes ondes, attirant même les plus réservés dans son orbite de fun.
                    </p>
                </div>
                <div class="lg:absolute lg:bottom-4 lg:right-4 mt-4 lg:mt-0">
                    <button type="button" class="rounded-full bg-color-button px-6 py-3 text-base font-semibold text-white shadow-sm">Faire un devis</button>
                </div>
            </div>

            <div class="mb-24 flex flex-col justify-center items-center gap-10 mt-12 px-4">
                <h2 class="text-center mb-8 text-color-button text-[25px] sm:text-[35px] font-bold">Budget Photobooth : Capturez la Magie Sans Casser la Tirelire !</h2>
                <div class="flex justify-center flex-wrap gap-24 mt-4">
                    <div class="cursor-pointer relative rounded-[25px] shadow-lg border-8 border-WHITE w-full sm:w-80 h-[40rem] transition-transform transform hover:scale-105">
                        <img class="w-full h-full rounded-[15px]" src="{{ asset('images/bornes/borne_1.png') }}" alt="Photobooth">
                        <div class="flex justify-center mt-4 mb-2">
                            <button class="bg-white text-[#00ac9f] px-4 py-2 rounded-[8px] font-coolvetica font-bold">Voir la borne ></button>
                        </div>
                    </div>
                    <div class="cursor-pointer relative rounded-[25px] shadow-lg border-8 border-WHITE w-full sm:w-80 h-[40rem] transition-transform transform hover:scale-105">
                        <img class="w-full h-full rounded-[15px]" src="{{ asset('images/bornes/borne_2.png') }}" alt="Photobooth">
                        <div class="flex justify-center mt-4 mb-2">
                            <button class="bg-white text-[#00ac9f] px-4 py-2 rounded-[8px] font-coolvetica font-bold">Voir la borne ></button>
                        </div>
                    </div>
                    <div class="cursor-pointer relative rounded-[25px] shadow-lg border-8 border-WHITE w-full sm:w-80 h-[40rem] transition-transform transform hover:scale-105">
                        <img class="w-full h-full rounded-[15px]" src="{{ asset('images/bornes/borne_3.png') }}" alt="Photobooth">
                        <div class="flex justify-center mt-4 mb-2">
                            <button class="bg-white text-[#00ac9f] px-4 py-2 rounded-[8px] font-coolvetica font-bold">Voir la borne ></button>
                        </div>
                    </div>
                </div>
            </div>

            <button type="button" class="mt-8 mb-4 md:mb-8 rounded-full bg-color-button px-4 md:px-6 py-2 md:py-4 text-base font-semibold text-white shadow-sm">Choisir ma borne</button>

        </div>

    </div>

    <faq></faq>

    <div class="flex justify-center px-4">
        <div class="w-full md:w-[75%] lg:w-[50%] h-auto md:h-[300px] bg-[#00283D] text-white border-8 border-[#00AC9F] font-bold py-4 px-4 md:px-8 rounded-[50px] flex flex-col items-center justify-center text-center">
            <div class="flex flex-col md:flex-row items-center justify-center space-y-4 md:space-y-0 md:space-x-4">
                <p class="text-[20px] md:text-[30px]">Réserver maitenant pour garantir votre date !</p>
            </div>
            <button type="button" class="mt-8 mb-4 md:mb-8 rounded-full bg-color-button px-4 md:px-6 py-2 md:py-4 text-base font-semibold text-white shadow-sm">Faire un devis</button>
        </div>
    </div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-24 justify-center items-center mt-24">
        <div class="mb-12 flex flex-col justify-center items-center gap-10 mt-12">
            <h2 class="text-center text-color-button text-[25px] sm:text-[35px] font-bold">Votre Devis Photobooth Sans Frais Cachés</h2>
            <div class="font-coolvetica font-bold text-center text-[17px] text-[#070B0E] leading-5 px-4 sm:px-8 lg:px-16">
                <p>
                    Notre engagement envers la transparence des prix incarne notre dévouement à offrir un service
                    exceptionnel et fiable. En choisissant notre entreprise, vous bénéficiez d'une clarté absolue : le devis fourni détaille
                    chaque aspect de votre service sans frais cachés ni additions inattendues. Nous valorisons la confiance et
                    la satisfaction de nos clients, garantissant une expérience sans équivoque où l'intégrité
                    de notre tarification reflète notre promesse de qualité et de professionnalisme. 
                </p>
            </div>

            <button type="button" class="mt-8 mb-8 rounded-full bg-color-button px-4 py-2 text-base font-semibold text-white shadow-sm">Je passe à l'action</button>
        </div>
    </div>

    <div class="bg-[#00283d] py-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center text-white">
                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-bold mb-8 font-sf-pro-display font-bold underline text-[#00ac9f]">Contactez-nous pour toute demande particulière</h3>
                <div class="flex flex-col md:flex-row md:space-x-12 justify-center items-center">
                    <div class="flex flex-col items-center md:items-start space-y-6">
                        <div class="flex items-center space-x-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-[#00AC9F]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                            </svg>                              
                            <p class="text-lg font-sf-pro-display font-bold">07 84 86 71 81</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-[#00AC9F]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                            <p class="text-lg font-sf-pro-display font-bold">contact@soboothparis.com</p>
                        </div>
                    </div>
                    <div class="mt-8 md:mt-0 md:w-1/2">
                        <p class="font-coolvetica font-bold text-sm sm:text-base lg:text-lg leading-relaxed text-center md:text-left">
                            Votre événement est unique, et votre expérience de photomaton devrait l'être aussi. 
                            Partagez votre vision, votre thème et la personnalité de vos invités. 
                            Nous concevrons des filtres sur-mesure qui font écho à l'ambiance de votre événement. 
                            Pensez à des accessoires thématiques pour une fête rugissante des années 20, ou à des 
                            hashtags personnalisés pour le lancement d'une marque. Nous veillerons à ce que votre 
                            photomaton s'intègre parfaitement à votre événement, dépassant les attentes et suscitant 
                            un véritable plaisir. Vos invités ne partiront pas seulement avec des photos, ils partiront 
                            avec des histoires gravées en pixels.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    -->
@endsection
