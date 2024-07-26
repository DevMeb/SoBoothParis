@extends('app')

@section('title', 'Page d\'accueil')

@section('content')
    <div class="relative">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 z-[100]">
            <img class="m-auto mt-12 mb-8 rounded-[30px] max-w-full h-auto" src="{{ asset('images/accueil/location_photobooth.jpg') }}" alt="Image bannière">

            <div class="mb-12 flex flex-col justify-center items-center gap-10 mt-12">
                <h2 class="text-center text-color-button text-[25px] sm:text-[35px] font-bold">Location de Photobooth</h2>
                <div class="font-coolvetica font-bold text-center text-[17px] text-[#070B0E] leading-5 px-4 sm:px-8 lg:px-16">
                    <p>
                        Préparez-vous à être flashés ! Chez So Booth Paris, nous faisons de la location de photobooth une véritable aventure, pas juste un clic sur un bouton. Imaginez un monde où chaque sourire, chaque grimace et chaque pose devient un trésor mémorable.
                    </p>
                    <br>
                    <p>Que vous planifiez le mariage de l'année, une fête d'anniversaire ou une réunion de famille, ou une réunion de famille où même l'oncle le plus réservé se lâche, notre gamme de photobooth personnalisés est là pour épicer chaque occasion. Oubliez la location de photomaton classique, plongez dans l'univers So Booth Paris et découvrez nos tarifs qui ne feront pas pleurer votre portefeuille.
                    </p>
                    <br>
                    <p>Embarquez dans l'expérience unique du photobooth, où personnaliser votre expérience devient une partie de plaisir. Chaque animation photo booth est une promesse de rire, de partage et de souvenirs inoubliables, faisant de chaque instant un moment d'exception.
                    </p>
                </div>
            </div>

            <!-- Bornes -->

            <div class="mb-24 flex flex-col justify-center items-center gap-10 mt-12 px-4">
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

        <!-- Fond bleu -->

        <div class="bg-gradient-to-r from-color-start to-color-end p-12">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 z-[100]">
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

                <!-- Barre horizontale -->

                <div class="flex justify-center items-center mt-12">
                    <div class="w-1/4 h-1 bg-white"></div>
                </div>

                <div class="flex justify-center items-center mt-20 mb-52">
                    <div class="relative flex items-center">
                        <!-- Bouton -->
                        <button class="shadow-[-12px_7px_25px_1px_#9C23DD,0px_16px_16px_0px_#00C2FF] relative bg-gradient-to-r from-color-start-button to-color-end-button text-white font-bold py-4 px-8 rounded shadow-lg">Faire un devis gratuitement</button>
                        <!-- Icône -->
                        <img src="{{ asset('images/accueil/icone_barre_horrizontale.png') }}" alt="Icon" class="absolute w-56 h-56 -top-32 -left-36"> <!-- Position absolue pour l'icône -->
                    </div>
                </div>

                <div class="mb-12 flex flex-col justify-center items-center gap-10 mt-12">
                    <h2 class="text-center text-color-button text-[25px] sm:text-[35px] font-bold">Location photobooth en ile-de-france et dans les régions voisines</h2>
                    <div class="flex flex-col lg:flex-row items-center lg:justify-between sm:gap-4">
                        <!-- Image -->
                        <div class="mb-8 lg:mb-0 flex justify-center lg:w-1/2">
                            <img src="{{ asset('images/accueil/idf_ia.png') }}" alt="Photobooth" class="rounded-[35px] shadow-lg h-[400px] lg:h-[600px] w-auto">
                        </div>
                        <!-- Texte -->
                        <div class="lg:w-1/2 font-coolvetica font-bold text-white text-[18px] px-4 lg:px-0">
                            <p class="mb-4">À la recherche d'une idée brillante pour animer votre prochain événement en Île-de-France ou dans ses régions avoisinantes ?</p>
                            <p class="mb-4">Chez So Booth Paris, nous comprenons l'importance de chaque détail. C'est pourquoi nous offrons un service de location de photobooth flexible, clé en main et étendu, couvrant toute l'Île-de-France et au-delà, garantissant que votre événement, grand ou petit, sera mémorable.</p>
                            <p class="mb-4">Nos photobooths, faciles à utiliser et entièrement personnalisables, sont parfaits pour tous types d'occasions : mariages, anniversaires, cérémonies ou bar mitzvah.</p>
                            <p class="mb-4">Vous nommez l'événement, nous y ajoutons la vie !</p>
                            <p class="mb-4">Avec notre support client très réactif, organiser la location de votre photobooth est aussi simple que de dire "cheese".</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 font-coolvetica font-bold text-white">
                        <!-- Card 1 -->
                        <div class="flex items-start space-x-4">
                            <img src="{{ asset('images/accueil/icone_reactivite.png') }}" alt="Réactivité" class="h-28">
                            <div>
                                <h3 class="mb-2 text-[20px]">Réactivité</h3>
                                <p class="font-catamaran text-[15px]">Nous garantissons une réponse rapide aux diverses demandes des clients, dans toute l'Île-de-France, en moins de 24H. Contactez-nous par téléphone pour les événements de dernières minutes.</p>
                            </div>
                        </div>
                        <!-- Card 2 -->
                        <div class="flex items-start space-x-4">
                            <img src="{{ asset('images/accueil/icone_service.png') }}" alt="Services Personnalisés" class="h-28">
                            <div>
                                <h3 class="mb-2 text-[20px]">Services Personnalisés</h3>
                                <p class="font-catamaran text-[15px]">Bénéficiez de notre expérience pour avoir des conseils personnalisés sur l'emplacement idéal du photobooth pour faire les plus belles photos.</p>
                            </div>
                        </div>
                        <!-- Card 3 -->
                        <div class="flex items-start space-x-4">
                            <img src="{{ asset('images/accueil/icone_flexibilite.png') }}" alt="Flexibilité" class="h-28">
                            <div>
                                <h3 class="mb-2 text-[20px]">Flexibilité</h3>
                                <p class="font-catamaran text-[15px]">Vous avez la possibilité de choisir les horaires qui vous conviennent le mieux, quelque soit le jour de l'événement.</p>
                            </div>
                        </div>
                        <!-- Card 4 -->
                        <div class="flex items-start space-x-4">
                            <img src="{{ asset('images/accueil/icone_transparence.png') }}" alt="Transparance" class="h-28">
                            <div>
                                <h3 class="mb-2 text-[20px]">Transparence</h3>
                                <p class="font-catamaran text-[15px]">Notre politique est basée sur la transparence totale avec une tarification claire et sans surprises. Louer un photobooth en toute tranquillité avec notre livraison gratuite dans toute l'Île-de-France : votre satisfaction garantie, sans frais supplémentaires.</p>
                            </div>
                        </div>
                        <!-- Card 5 -->
                        <div class="flex items-start space-x-4">
                            <img src="{{ asset('images/accueil/icone_confort.png') }}" alt="Confort du clé en main" class="h-28">
                            <div>
                                <h3 class="mb-2 text-[20px]">Confort du clé en main</h3>
                                <p class="font-catamaran text-[15px]">Vous bénéficiez d'une solution clé en main, en bénéficiant d'un service complet sans avoir à se soucier de l'aspect logistique.</p>
                            </div>
                        </div>
                        <!-- Card 6 -->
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
                    <!-- Left Column -->
                    <div class="flex flex-col space-y-8 lg:w-1/3">
                        <!-- Feature 1 -->
                        <div class="flex items-start space-x-4">
                            <img src="{{ asset('images/accueil/icone_tactile.png') }}" alt="Écran Tactile" class="h-28">
                            <div>
                                <h3 class="mb-2 text-[20px]">Écran Tactile</h3>
                                <p class="font-catamaran text-[15px]">Une interface ludique et intuitive qui guide vos invités à travers l'expérience photobooth avec la facilité d'un glissement de doigt.</p>
                            </div>
                        </div>
                        <!-- Feature 2 -->
                        <div class="flex items-start space-x-4">
                            <img src="{{ asset('images/accueil/icone_filtre.png') }}" alt="Filtre Personnalisé" class="h-28">
                            <div>
                                <h3 class="mb-2 text-[20px]">Filtre Personnalisé</h3>
                                <p class="font-catamaran text-[15px]">Customiser votre contour photo selon vos désirs pour que chaque cliché se transforme en véritables oeuvres d'art.</p>
                            </div>
                        </div>
                        <!-- Feature 3 -->
                        <div class="flex items-start space-x-4">
                            <img src="{{ asset('images/accueil/icone_galerie.png') }}" alt="Galerie Web" class="h-28">
                            <div>
                                <h3 class="mb-2 text-[20px]">Galerie Web</h3>
                                <p class="font-catamaran text-[15px]">La caverne d'Ali Baba numérique, où les rires et les sourires de votre soirée sont conservés pour l'éternité.</p>
                            </div>
                        </div>
                        <!-- Feature 4 -->
                        <div class="flex items-start space-x-4">
                            <img src="{{ asset('images/accueil/icone_flash.png') }}" alt="Flash" class="h-28">
                            <div>
                                <h3 class="mb-2 text-[20px]">Flash</h3>
                                <p class="font-catamaran text-[15px]">Souriez, vous êtes Flashé ! Capturez le bonheur plus vite que l'éclair.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Center Image -->
                    <div class="my-12 lg:my-0 lg:w-1/3 flex justify-center">
                        <img src="{{ asset('images/accueil/photobooth.png') }}" alt="Photobooth" class="rounded-lg h-96 w-auto">
                    </div>
                    <!-- Right Column -->
                    <div class="flex flex-col space-y-8 lg:w-1/3">
                        <!-- Feature 5 -->
                        <div class="flex items-start space-x-4">
                            <img src="{{ asset('images/accueil/icone_photo.png') }}" alt="Photo Haute Définition" class="h-28">
                            <div>
                                <h3 class="mb-2 text-[20px]">Photo Haute Définition</h3>
                                <p class="font-catamaran text-[15px]">Les tirages photos sont tellement nettes, que vous pourriez vous demander si vos invités n'ont pas été secrètement recrutés par des agences de mannequins.</p>
                            </div>
                        </div>
                        <!-- Feature 6 -->
                        <div class="flex items-start space-x-4">
                            <img src="{{ asset('images/accueil/icone_impression.png') }}" alt="Impression Instantanée Illimitée" class="h-28">
                            <div>
                                <h3 class="mb-2 text-[20px]">Impression Instantanée Illimitée</h3>
                                <p class="font-catamaran text-[15px]">Imaginez une fête où les photos ne s'épuisent jamais, comme une fontaine magique de souvenirs qui imprime à l'infini.</p>
                            </div>
                        </div>
                        <!-- Feature 7 -->
                        <div class="flex items-start space-x-4">
                            <img src="{{ asset('images/accueil/icone_mode.png') }}" alt="Mode Boomerang et GIF" class="h-28">
                            <div>
                                <h3 class="mb-2 text-[20px]">Mode Boomerang et GIF</h3>
                                <p class="font-catamaran text-[15px]">Pour ceux qui aiment voir leurs amis faire la même grimace, encore et encore.</p>
                            </div>
                        </div>
                        <!-- Feature 8 -->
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

        <!-- Filtre en 4 étapes -->

        <div class="h-[800px] relative bg-no-repeat bg-contain bg-small-custom-x md:bg-center" style="background-image: url('{{ asset('images/accueil/filtre_etapes.png') }}');">
            <h2 class="text-left text-3xl font-bold pt-12 pb-12 pl-12 text-[#00AC9F]">Votre filtre <span class="bg-[#003B54] rounded p-1"> personnalisé </span> <br> <span class="pl-20"> en 4 étapes </span></h2>

            <div class="grid grid-cols-1 gap-12 w-[95%] md:w-[90%] lg:w-[80%] xl:w-[75%] mx-auto">
                <!-- Step 1 -->
                <div class="flex justify-left pl-2 md:justify-start lg:ml-28 xl:ml-44">
                    <div class="text-left leading-4 min-w-64">
                        <h3 class="font-bold text-[#003B54] text-[22px]">ÉTAPE 1</h3>
                        <p class="font-coolvetica font-semibold text-[#003B54] text-[18px] pt-1">Définir le format</p>
                        <p class="font-catamaran font-thin text-[#070B0E] text-[15px] pt-2">Choisir le format de votre cadre <br> photo parmi ceux proposés.</p>
                    </div>
                </div>
                <!-- Step 2 -->
                <div class="flex justify-left pl-2 md:justify-end lg:mr-18">
                    <div class="text-left leading-4 min-w-64">
                        <h3 class="font-bold text-[#0085FC] text-[22px]">ÉTAPE 2</h3>
                        <p class="font-coolvetica font-semibold text-[#0085FC] text-[18px] pt-1">Personnalisation du filtre</p>
                        <p class="font-catamaran font-thin text-[#070B0E] text-[15px] pt-2">Personnaliser la couleur et le design <br>
                            de votre contour photo selon vos <br> envies.</p>
                    </div>
                </div>
                <!-- Step 3 -->
                <div class="flex justify-left pl-2 md:justify-start lg:ml-28 xl:ml-40">
                    <div class="text-left leading-4 min-w-64">
                        <h3 class="font-bold text-[#AA2AAE] text-[22px]">ÉTAPE 3</h3>
                        <p class="font-coolvetica font-semibold text-[#AA2AAE] text-[18px] pt-1">Customisation</p>
                        <p class="font-catamaran font-thin text-[#070B0E] text-[15px] pt-2">Envoyer les éléments du texte <br> 
                            personnalisé pour la création du filtre.</p>
                    </div>
                </div>
                <!-- Step 4 -->
                <div class="flex justify-left pl-2 md:justify-end lg:mr-18">
                    <div class="text-left leading-4 min-w-64">
                        <h3 class="font-bold text-[#00AC9F] text-[22px]">ÉTAPE 4</h3>
                        <p class="font-coolvetica font-semibold text-[#00AC9F] text-[18px] pt-1">Validation</p>
                        <p class="font-catamaran font-thin text-[#070B0E] text-[15px] pt-2">Votre filtre est prêt pour le jour J.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-12 flex justify-center">
            <div class="bg-teal-500 text-white font-bold py-4 px-8 rounded-full shadow-lg text-center">
                <p>Découvrez votre solution personnalisée</p>
                <button class="mt-4 bg-gradient-to-r from-green-400 to-blue-500 text-white font-bold py-2 px-6 rounded-full shadow-lg hover:from-green-500 hover:to-blue-600">Je fais ma demande</button>
            </div>
        </div>
    </div>

@endsection
