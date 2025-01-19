@extends('app')

@section('title', 'SoBoothParis - Miroir')

@section('content')
<!-- Premier fond blanc -->

<!-- Location de Photobooth-->
<section class="section_base pt-[30px]">
    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/accueil/bannieres/miroir/pc.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/accueil/bannieres/miroir/tablet.png') }}">
        
        <img src="{{ asset('images/accueil/bannieres/miroir/mobile.png') }}" alt="Location Photobooth bannière"/>
    </picture>
</section>

<section class="section_base_padding_bottom">

    <h1 class="title_base">Photobooth Miroir Personnalisé : Faites-le à votre Image</h1>
    <!-- <dynamic-title title="Location Photobooth"></dynamic-title> -->
    <p class="p_base">
        Votre mariage mérite une animation qui sort du lot,
        et notre Photobooth Miroir Personnalisé est là pour impressionner !
        Avec son design raffiné et son écran tactile interactif,
        il transforme chaque pose en une expérience unique.
    </p>
    <p class="p_base">
        Et ce n’est pas tout : animations interactives,
        cadres personnalisés et émojis déjantés viennent transformer chaque photo en un moment de pure folie.
        Vos invités vont se bousculer pour poser devant cet écran magique,
        et repartir avec des souvenirs qu’ils afficheront fièrement… même dans la salle de réunion !
    </p>
    <p class="p_base">
        Parce qu’un mariage, c’est bien plus qu’une belle déco.
        Offrez à vos convives une animation élégante, fun et mémorable.
        Réservez dès maintenant notre photobooth Miroir et faites 
        de votre événement un chef-d’œuvre interactif !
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

<!-- L'art de personnaliser votre photomaton -->
<section class="section_base_padding_bottom">
    <h2 class="title_base">Miroir Photobooth à louer pour votre mariage</h2>
    <div class="flex flex-col lg:flex-row justify-center items-center gap-10">
        <div class="flex pb-16 lg:pb-0">
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/miroir/8.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/miroir/8.png') }}">
                <img src="{{ asset('images/cadres/mobile/miroir/8.png') }}" alt="Cadre 8" class="relative shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)] translate-y-16 -rotate-[8deg] z-20"/>
            </picture>
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/miroir/7.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/miroir/7.png') }}">
                <img src="{{ asset('images/cadres/mobile/miroir/7.png') }}" alt="Cadre 7" class="relative shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)] translate-y-8 -rotate-[4deg] z-10"/>
            </picture>
            <picture>
                <source media="(min-width: 1440px)" srcset="{{ asset('images/cadres/pc/miroir/6.png') }}">
                <source media="(min-width: 768px)" srcset="{{ asset('images/cadres/tablet/miroir/6.png') }}">
                <img src="{{ asset('images/cadres/mobile/miroir/6.png') }}" alt="Cadre 6" class="relative shadow-[0px_0px_14px_3px_rgba(0,_0,_0,_0.7)] z-20"/>
            </picture>
        </div>
        
        <div class="flex flex-col gap-y-7 justify-center items-start lg:w-[600px]">
            <p class="p_base">
                Envie de surprendre vos invités avec une animation qui allie élégance et innovation ?
                Avec notre Miroir Photobooth à louer pour votre mariage, ajoutez une touche de fun et
                de glamour à votre grand jour pour des souvenirs aussi uniques que vous !
            </p>
            <p class="p_base">
                Son design haut de gamme et son écran dynamique sauront charmer toutes les générations.
                Même tonton Paul, pourtant allergique aux photos,
                ne pourra pas résister à ses animations interactives et ses filtres personnalisés. 
            </p>
            <p class="p_base">
                Chaque mariage mérite une touche d’exception. En louant notre miroir photobooth,
                vous offrez bien plus qu’une simple photo : vous créez une ambiance unique
                où élégance et convivialité se mêlent à la perfection.
            </p>
        </div>
    </div>
</section>

<!-- GIF -->
<section class="section_base_padding_bottom">
    <h2 class="title_base">Décor Photobooth Premium pour votre Borne Miroir</h2>
    <div class="flex flex-col lg:flex-row justify-center items-center gap-10">
        <div class="flex flex-col gap-y-7 justify-center items-start lg:w-[600px]">
            <p class="p_base">
                Offrez à vos photos un cadre à la hauteur de votre événement avec notre décor photobooth premium.
                Chic, élégant, et parfaitement adapté à votre borne Miroir, 
                chaque toile de fond est conçue pour sublimer vos clichés.
            </p>
            <p class="p_base">
                Que vous préfériez un design sobre ou audacieux, 
                nos décors s’adaptent à tous les styles, transformant chaque photo en un moment d’exception.
                Avec leurs dimensions généreuses et leur qualité irréprochable, 
                ils captivent l’attention et ajoutent une touche inimitable à votre événement.
            </p>
            <p class="p_base">
                Envie d’une décoration photobooth qui reflète votre personnalité ?
                Notre service sur-mesure est là pour répondre à toutes vos envies.
                Contactez-nous et faites de votre photobooth un véritable chef-d’œuvre !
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

<!-- Réservez votre expérience 360° dès maintenant -->
<section class="section_base_padding_bottom py-[30px] lg:pb-[70px] bg-color-dark relative z-[12]">
    <h2 class="title_base text-white">Borne Photo Miroir Chic</h2>
    <p class="p_white lg:w-2/3">
        Rien de tel qu’une touche de sophistication pour marquer les esprits.
        Avec notre Photobooth Miroir, chaque photo devient une œuvre d’art
        et chaque moment une expérience inoubliable.
    </p>

    <p class="p_white lg:w-2/3">
        Alliant technologie et design prestigieux,
        cette borne photo chic est idéale pour sublimer vos mariages,
        anniversaires ou soirées d’exception. 
        Offrez à vos invités une animation distingué et hors du commun qu’ils n’oublieront jamais.
    </p>

    <p class="p_white lg:w-2/3">
        Réservez dès maintenant votre borne photo
        chic dès aujourd’hui et offrez à vos invités l’excellence.
    </p>
    
    <picture>
        <source media="(min-width: 1440px)" srcset="{{ asset('images/pc/miroir/360.png') }}">
        <source media="(min-width: 768px)" srcset="{{ asset('images/tablet/miroir/360.png') }}">
        <img src="{{ asset('images/mobile/miroir/360.png') }}" class="rounded-2xl" alt="360"/>
    </picture>

    <div class="flex items-center justify-evenly w-full md:w-2/3">
        <a href="{{ route('devis') }}" class="button_base">En savoir +</a>
        <a href="{{ route('devis') }}" class="button_base">Faire un devis</a>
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

<!-- Comment louer un photobooth -->
<section class="relative section_base_padding_bottom bg-color-dark relative z-[12]">

    <div class="flex flex-col items-center justify-center lg:flex-row gap-4 md:gap-8 pb-8">
        <picture>
            <source media="(min-width: 1440px)" srcset="{{ asset('images/icones/setting/pc.png') }}">
            <source media="(min-width: 768px)" srcset="{{ asset('images/icones/setting/tablet.png') }}">
            <img src="{{ asset('images/icones/setting/mobile.png') }}" alt="Engrenage icone" />
        </picture>
        
        <h2 class="title_base text-white uppercase font-arimo font-bold leading-7">Comment louer une borne photobooth ?</h2>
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
        "question" => "Qu'est-ce qui rend le photobooth miroir différent d'un photobooth classique ?",
        "answer" => "Le <strong>photobooth miroir</strong> combine élégance et technologie avec une <strong>surface tactile interactive</strong> 
                    qui attire lʼattention de tous vos invités. <br/><br/>

                    Contrairement à un photobooth classique, il propose des <strong>animations ludiques</strong>, des <strong>émojis</strong>, et des 
                    <strong>messages personnalisés</strong> directement affichés à lʼécran, rendant chaque photo encore plus spéciale et interactive.",
    ],
    [
        "question" => "Comment la borne miroir engage-t-il les invités lors d'un événement ?",
        "answer" => "Le <strong>miroir</strong> invite vos convives à devenir les stars de lʼévénement grâce à des <strong>animations personnalisées</strong> 
                    et des <strong>messages humoristiques</strong>. <br/><br/>

                    Sa <strong>surface tactile</strong> et ses fonctionnalités intuitives rendent lʼexpérience ludique et mémorable, même pour les 
                    invités les plus timides.",
    ],
    [
        "question" => "Quelle est la taille minimale de l'espace nécessaire pour le miroir booth ?",
        "answer" => "Le <strong>miroir booth</strong> nécessite un espace de <strong>3m x 3m</strong> pour garantir une installation confortable 
                    et permettre aux invités de profiter pleinement de lʼexpérience. <br/><br/>

                    Cet espace inclut la borne, les accessoires, et lʼarrière-plan.",
    ],
    [
        "question" => "Comment le miroir magique peut-il être personnalisé pour un mariage ?",
        "answer" => "Pour un mariage, le <strong>miroir magique</strong> peut être entièrement personnalisé :  intégrez vos noms, la date, ou un message 
                    romantique directement sur les animations et les cadres photo. 
                    Ajoutez des thèmes élégants ou fun, et optez pour des accessoires 
                    premium pour refléter parfaitement lʼambiance de votre grand jour.",
    ],
    [
        "question" => "Peut-on utiliser le miroir booth à l'extérieur ?",
        "answer" => "Oui, le <strong>miroir booth</strong> peut être utilisé à lʼextérieur sous certaines conditions. <br/><br/>

                    Il est essentiel de prévoir un <strong>espace couvert ou abrité</strong> pour protéger lʼéquipement des intempéries, tout en 
                    garantissant un accès à une prise électrique à proximité.",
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