@extends('app')

@section('title', 'SoBoothParis - Photobooth Entreprise')

@section('content')
<!-- Premier fond blanc -->

<!-- Location de Photobooth-->
<section class="section_base pt-[30px]">
    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/accueil/bannieres/entreprise/pc.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/accueil/bannieres/entreprise/tablet.png') }}">
        
        <img src="{{ asset('images/accueil/bannieres/entreprise/mobile.png') }}" alt="Location Photobooth bannière"/>
    </picture>
</section>

<section class="section_base">

    <h1 class="title_base">Location de Photobooth pour Entreprises</h1>
    <!-- <dynamic-title title="Location Photobooth"></dynamic-title> -->
    <p class="p_base">
        Vous cherchez à dynamiser votre prochain événement corporate ?
        Offrez à vos collaborateurs une animation photo unique avec notre photobooth entreprise.
        Que ce soit pour un séminaire, un lancement de produit ou un salon,
        notre borne apporte interactivité et fun.
    </p>
    <p class="p_base">
        Personnalisez chaque photo avec le logo de 
        votre entreprise pour amplifier votre visibilité
        et laisser une empreinte durable auprès des invités.
    </p>
    <p class="p_base">
        Avec des impressions instantanées et des cadres élégants,
        vos participants repartent avec des souvenirs exclusifs de qualité professionnelle.
        De plus, nos options permettent d’adapter chaque animation
        à l’ambiance de votre événement pour un maximum d’impact.
    </p>
    <p class="p_base">
        Simple à installer, notre photobooth crée des moments d’échange
        qui renforcent les liens entre vos équipes. 
        Faites la différence lors de votre prochain événement.
         Demandez un devis dès maintenant !
    </p>
</section>

<!-- Catalogue de Bornes Photo : Des options pour chaque occasion ! -->
<section class="section_base_padding_bottom gap-y-14">
    <h2 class="title_base leading-7 md:leading-0">Location de Borne Photo : Une animation ludique pour vos événements</h2>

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
    <h2 class="title_base">Organisez une Soirée d'Entreprise à Paris</h2>
    
    <div class="flex flex-col lg:flex-row justify-center items-center gap-8">
        <picture class="flex justify-center items-center lg:w-1/2">
            <source media="(min-width: 1440px)" srcset="{{ asset('images/accueil/idf/entreprise/pc.png') }}">
            <source media="(min-width: 768px)" srcset="{{ asset('images/accueil/idf/entreprise/tablet.png') }}">
            <img src="{{ asset('images/accueil/idf/entreprise/mobile.png') }}" alt="Idf image" class="rounded-xl"/>
        </picture>
        
        <div class="flex flex-col gap-y-7 justify-center items-start lg:w-2/3">
            <p class="p_white">
                Offrez à votre prochaine soirée d’entreprise à Paris une animation qui marque les esprits.
                Un photobooth ne se contente pas de capturer des clichés :
                il crée des interactions spontanées entre collègues,
                brisant la glace et générant des moments de complicité.
            </p>
            <p class="p_white">
                Imaginez vos équipes s'amusant, posant avec des accessoires personnalisés, et se découvrant sous un autre jour.
                Chaque photo personnalisée avec votre logo devient un outil de 
                communication puissant, renforçant votre image de marque bien au-delà de l’événement. 
            </p>
            <p class="p_white">
                Partagées sur les réseaux sociaux, 
                les photos prolongent l’expérience et augmentent la visibilité
                de votre entreprise. Créez des souvenirs uniques tout en solidifiant
                l’esprit d’équipe !
            </p>
            <p class="p_white">
                Avec notre support client très réactif,
                organiser la location de votre borne photo
                est aussi simple que de dire "ouistitiii".
            </p>
        </div>      
    </div>
    
</section>

<!-- L'art de personnaliser votre photomaton -->
<section class="section_base">
    <h2 class="title_base">Animation Soirée Entreprise</h2>
    <div class="flex flex-col lg:flex-row justify-center items-center gap-10">
        <div class="flex pb-16 lg:pb-0">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/entreprise/8.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/entreprise/8.png') }}">
                <img src="{{ asset('images/cadres/mobile/entreprise/8.png') }}" alt="Cadre 8" class="relative shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)] translate-y-16 -rotate-[8deg] z-20"/>
            </picture>
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/entreprise/7.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/entreprise/7.png') }}">
                <img src="{{ asset('images/cadres/mobile/entreprise/7.png') }}" alt="Cadre 7" class="relative shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)] translate-y-8 -rotate-[4deg] z-10"/>
            </picture>
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/entreprise/6.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/entreprise/6.png') }}">
                <img src="{{ asset('images/cadres/mobile/entreprise/6.png') }}" alt="Cadre 6" class="relative shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)] z-20"/>
            </picture>
        </div>
        
        <div class="flex flex-col gap-y-7 justify-center items-start lg:w-[600px]">
            <p class="p_base">
                Faites de votre soirée d’entreprise un moment que personne n'oubliera !
            </p>
            <p class="p_base">
                Transformez vos collaborateurs en véritables stars,
                avec des accessoires fun et des poses dignes d'un
                tapis rouge. Promis, même le collègue le
                plus introverti finira par se prêter au jeu !
            </p>
            <p class="p_base">
                Et ce n'est pas juste pour s'amuser :
                chaque photo, avec votre logo en vedette,
                devient un atout marketing. En un clic,
                vos collaborateurs repartent avec des souvenirs
                qu’ils afficheront fièrement, 
                et votre marque gagne en visibilité.
            </p>
            <p class="p_base">
                Le résultat ? Une soirée animée,
                une équipe soudée, et des souvenirs
                qui continueront de faire parler de vous !
            </p>
        </div>
    </div>
    
</section>


<!-- Vidéos -->
<section class="section_base_padding_bottom">
    <h2 class="title_base">360 Photobooth Anniversaire</h2>
    <p class="p_base">
        Dites adieu aux soirées d’entreprise sans éclat !
        Avec notre photobooth 360 et sa cabine LED,
        préparez-vous à faire monter l’ambiance d'un cran.
    </p>

    <p class="p_base">
        Le meilleur ? 
        Vos invités se verront en direct sur notre télévision
        de 43 pouces avec des effets époustouflants. 
        Les rires et les applaudissements fusent, 
        et en quelques secondes, chacun repart avec sa
        vidéo grâce à notre station de partage ultra-rapide.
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
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/entreprise/1.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/tablet/entreprise/1.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/entreprise/1.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/entreprise/2.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/tablet/entreprise/2.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/entreprise/2.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/entreprise/3.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/tablet/entreprise/3.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/entreprise/3.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    
        <video autoplay loop muted>
            <source media="(min-width: 1440px)" src="{{ asset('videos/pc/entreprise/4.mp4') }}" type="video/mp4">
            <source media="(min-width: 768px)" src="{{ asset('videos/tablet/entreprise/4.mp4') }}" type="video/mp4">
            <source src="{{ asset('videos/mobile/entreprise/4.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
    
</section>

<!-- Réservez votre expérience 360° dès maintenant -->
<section class="section_base_padding_bottom py-[30px] lg:pb-[70px] bg-color-dark relative z-[12]">
    <h2 class="title_base text-white">Le Miroir Magique pour votre Soirée d’Entreprise</h2>
    <p class="p_white lg:w-2/3">
        Chaque team building est unique, et vos animations devraient l'être aussi.
        Partagez avec nous la vision de votre événement, vos objectifs d'équipe
        et l’atmosphère que vous souhaitez créer.
        Que vous recherchiez des moments interactifs,
        des expériences engageantes ou des défis collaboratifs,
        nous adaptons nos solutions pour refléter l’ambiance unique de votre événement.
        Vos équipes repartiront avec bien plus que des photos,
        mais des souvenirs qui les rapprochent vraiment. 
        Offrez à vos équipes des souvenirs partagés qui vont au-delà des simples photos.
        Discutons ensemble pour créer des animations qui feront 
        la différence et laisseront une empreinte durable ! 
    </p>
    
    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/pc/entreprise/360.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/tablet/entreprise/360.png') }}">
        <img src="{{ asset('images/mobile/entreprise/360.png') }}" class="rounded-2xl" alt="360"/>
    </picture>

    <div class="flex items-center justify-evenly w-full md:w-2/3">
        <a href="{{ route('miroir') }}" class="button_base">En savoir +</a>
        <a href="{{ route('devis') }}" class="button_base">Faire un devis</a>
    </div>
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
            <a href="{{ route('photobooth') }}">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/evenements/pc/entreprise/1.png') }}">
                    <source media="(min-width: 768px)" srcset="{{ asset('images/evenements/tablet/entreprise/1.png') }}">
                    <img src="{{ asset('images/evenements/mobile/entreprise/1.png') }}" alt="Photobooth" />
                </picture>
            </a>
            <h3 class="title_base text-white text-xl">Photobooth</h3>
            <a href="{{ route('photobooth') }}" class="button_base font-arimo text-xs font-normal text-black bg-white hover:text-white">En savoir +</a>
        </div>
        <div class="flex flex-col items-center bg-custom-blue rounded-md p-4 gap-y-2">
            <a href="{{ route('360') }}">
                <picture>
                    <source media="(min-width: 1440px)" srcset="{{ asset('images/evenements/pc/entreprise/2.png') }}">
                    <source media="(min-width: 768px)" srcset="{{ asset('images/evenements/tablet/entreprise/2.png') }}">
                    <img src="{{ asset('images/evenements/mobile/entreprise/2.png') }}" alt="360 Photobooth" />
                </picture>
            </a>
            <h3 class="title_base text-white text-xl">360 Photobooth</h3>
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

<!-- Votre devis photobooth sans frais cachés -->
<section class="section_base_padding_bottom">
    <div class="flex flex-col lg:flex-row lg:flex-row-reverse justify-center items-center gap-y-xs_mobile">
        <h2 class="title_base">Animations Entreprises : Dynamisez Vos Événements</h2>
    </div>
    
    <p class="p_base">
        Transformez vos événements professionnels en leviers
        de performance avec le Photobooth Miroir ! Dynamisez la cohésion d’équipe,
        tout en augmentant la visibilité de votre marque grâce à des photos instantanées
        marquées de votre logo. C’est plus qu’une simple animation : 
        c’est un investissement dans votre culture d’entreprise et votre notoriété.
    </p>

    <p class="p_base">
        Le résultat ? Une ambiance survoltée,
        des moments d’échange authentiques, et un engagement
        renforcé qui perdure au-delà de vos événements corporate.
        Faites briller vos soirées corporate et boostez l’engagement
        avec une expérience mémorable.
    </p>

    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/pc/tableau.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/tablet/tableau.png') }}">
        <img src="{{ asset('images/mobile/tableau.png') }}" alt="Tableau" />
    </picture>

    <a href="{{ route('devis') }}" class="button_base mt-12">Je fais mon choix</a>
</section>

<faq :faqs="{{ json_encode([
    [
        "question" => "Peut-on ajouter le logo de notre entreprise sur les impressions photo ?",
        "answer" => "Oui, avec notre <strong>photobooth entreprise</strong>, vous pouvez ajouter le logo de votre société sur chaque impression photo. <br/><br/>

                    Cela renforce votre <strong>image de marque</strong> tout en créant des souvenirs personnalisés pour vos participants. Vous pouvez également intégrer un slogan, un message promotionnel ou vos couleurs pour refléter parfaitement lʼidentité de votre entreprise. <br/><br/>

                    Cʼest une solution idéale pour des événements corporate comme des <strong>lancements de produit</strong>, des <strong>salons</strong> ou des <strong>soirées professionnelles</strong>.",
    ],
    [
        "question" => "Le photobooth peut-il être utilisé pour collecter des données clients lors d'un événement ?",
        "answer" => "Absolument ! Notre <strong>photobooth corporate</strong> peut inclure une fonctionnalité de collecte de données clients. <br/><br/>

                    Par exemple, vos invités peuvent entrer leurs coordonnées (email, téléphone) avant de recevoir leur photo numérique. <br/><br/>

                    Cette collecte respecte pleinement les <strong>réglementations RGPD</strong>, garantissant que toutes les données sont sécurisées et utilisées uniquement avec le consentement explicite des participants. <br/><br/>

                    Cʼest une manière efficace de combiner <strong>animation ludique</strong> et <strong>stratégie marketing</strong>, tout en enrichissant votre base de contacts de manière élégante et interactive.",
    ],
    [
        "question" => "Quels types d'événements d'entreprise sont les plus adaptés pour un photobooth ?",
        "answer" => "Le <strong>photobooth pour entreprises</strong> sʼadapte à une grande variété dʼévénements corporate : <br/><br/>

                    <ul class='list-disc !px-10'>
                        <li><strong>Lancements de produit :</strong> Créez une expérience mémorable et 
                        partagée sur les réseaux sociaux.</li>
                        <li><strong>Salons professionnels :</strong> Attirez plus de visiteurs sur votre stand 
                        avec une animation engageante.</li>
                        <li><strong>Soirées dʼentreprise ou team building :</strong> Favorisez la cohésion et 
                        le fun avec des photos souvenirs.</li>
                        <li><strong>Conférences ou séminaires :</strong> Offrez une pause ludique et un 
                        souvenir à vos participants. Avec un <strong>photobooth entreprise</strong>, 
                        chaque événement devient plus interactif et mémorable.</li>
                    </ul>",
    ],
    [
        "question" => "Quels sont les avantages d'un photobooth lors d'un lancement de produit ?",
        "answer" => "Un <strong>photobooth pour lancement de produit</strong> est bien plus quʼune simple animation : <br/><br/>

                    <ul class='list-disc !px-10'>
                        <li><strong>Renforcez votre branding :</strong> Chaque photo peut inclure votre 
                        logo ou un message clé.</li>
                        <li><strong>Boostez la viralité :</strong> Les invités repartent avec des souvenirs 
                        quʼils partagent sur leurs réseaux sociaux, augmentant ainsi 
                        votre visibilité.</li>
                        <li><strong>Engagez vos invités :</strong> Une expérience interactive attire leur 
                        attention et crée une connexion émotionnelle avec votre produit.</li>
                        <li><strong>Collectez des données utiles :</strong> En intégrant des formulaires, le 
                        photobooth devient un outil marketing puissant pour votre 
                        entreprise.</li>
                    </ul>",
    ],
    [
        "question" => "Proposez-vous des options de personnalisation pour les entreprises souhaitant organiser des événements à thème ?",
        "answer" => "Oui, notre <strong>photobooth entreprise</strong> est entièrement personnalisable pour sʼintégrer à vos événements à thème. <br/><br/>

                    Vous pouvez choisir : 
                    <ul class='list-disc !px-10'>
                        <li>Des <strong>cadres photo adaptés</strong> à votre thème (corporate, rétro, 
                        futuriste).</li>
                        <li>Des <strong>logos, couleurs et textes</strong> spécifiques à votre événement.</li>
                        <li>Des accessoires amusants ou professionnels pour engager vos 
                        invités. Que ce soit pour un gala chic ou une soirée 
                        décontractée, nous adaptons le photobooth pour refléter votre 
                        vision et sublimer votre événement.</li>
                    </ul>",
    ],
]) }}"></faq>

<!-- Contactez-nous pour toute demande particulière -->
<section class="section_base_padding_bottom pt-6 bg-color-dark border border-x-0 border-y-4 lg:border-y-8 border-color-blue-sky">
    <h2 class="title_base underline">Animations Team Building pour renforcer la cohésion</h2>

    <div class="flex flex-col md:flex-col-reverse lg:flex-row lg:flex-row-reverse items-center justify-center gap-sm md:gap-base">
        <p class="p_white lg:w-1/2">
            Chaque team building est unique, et vos animations devraient l'être aussi.
            Partagez avec nous la vision de votre événement, vos objectifs 
            d'équipe et l’atmosphère que vous souhaitez créer.
            Que vous recherchiez des moments interactifs, 
            des expériences ou des défis collaboratifs, nous adaptons nos 
            solutions pour refléter l’ambiance unique de votre événement.
            Vos équipes repartiront avec bien plus que des photos,
            mais des souvenirs qui les rapprochent vraiment. 
            Offrez à vos équipes des souvenirs qui vont au-delà des simples photos.
            Discutons ensemble pour créer des animations qui feront la différence
            et laisseront une empreinte durable !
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