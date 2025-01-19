@extends('app')

@section('title', '5 astuces pour réussir votre expérience avec un 360 Vidéo Booth')

@section('description', 
"Découvrez nos 5 astuces pour réussir votre 360 Vidéo Booth. Impressionnez vos invités et créez des souvenirs uniques :
cliquez pour en savoir plus ! ")

@section('content')
<div class="section_base_padding_bottom">
    <!-- Titre principal -->
    <h1 class="title_base">
        5 astuces pour réussir votre expérience avec un 360 Vidéo Booth
    </h1>

    <p class="p_base">
        <a href="{{ route('360') }}" class="text-color-blue-sky">Le photobooth 360</a>, c’est bien plus qu’une animation : c’est l’occasion de capturer des
        moments uniques sous tous les angles, de faire sourire vos invités et de créer des souvenirs
        mémorables. Que vous organisiez un mariage, un anniversaire ou un événement
        professionnel, ce dispositif ajoute une touche de fun et d’originalité. Mais pour que tout soit
        parfait, découvrez nos 5 astuces pour réussir votre expérience et garantir un effet "wow"
        auprès de vos invités.
    </p>

    <img 
        src="{{ asset('images/blog/article1/header.jpg') }}" 
        alt="Un 360 Vidéo Booth installé dans une salle spacieuse et bien éclairée. " 
        class="w-auto rounded-lg"
    >

    <div class="flex flex-col gap-y-sm md:gap-y-base lg:gap-y-pc">
        <h2 class="title_base text-left">1. Préparez l’espace pour votre 360 Vidéo Booth</h2>
        <h3 class="p_base text-2xl"><strong>Choisir un emplacement adapté et spacieux</strong></h3>
        <p class="p_base">
            Un bon emplacement est essentiel pour maximiser l’impact de votre 360 Vidéo Booth.
            Privilégiez une zone dégagée, sans obstacles, pour permettre à vos invités de se déplacer
            librement et d’interagir sans gêne. Idéalement, choisissez un endroit visible et central pour
            attirer l’attention dès leur arrivée.
        </p>
        <h3 class="p_base text-2xl"><strong>Évitez les erreurs courantes dans l’installation</strong></h3>
        <p class="p_base">
            Pour que votre photobooth 360 soit pleinement opérationnel et apprécié de tous, il est
            crucial d'éviter certaines erreurs qui pourraient compromettre son utilisation. Voici les points
            à surveiller pour garantir une expérience fluide et optimale :
        </p>
        <ul class="p_base list-disc">
            <li>
                <strong>Espaces restreints :</strong> <br/> <br/>
                Prévoyez un espace dégagé d’au moins 3 à 4 mètres autour du 360 photobooth
                pour permettre à vos invités de se mouvoir librement. Si l’espace est limité, pensez à
                réorganiser certains meubles pour optimiser la zone. 
            </li>
            <li class="mt-8">
                <strong>Obstacles visuels :</strong> <br/> <br/>
                Assurez-vous qu’aucun fil ou meuble ne bloque l’accès ou ne crée de risques
                d’accidents. Sécurisez les câbles avec du ruban adhésif ou des goulottes.
            </li>
            <li class="mt-8">
                <strong>Mauvaise signalisation :</strong> <br/> <br/>
                Ajoutez des panneaux ou une signalisation visible pour guider vos invités. Nous
                pouvons également effectuer une démonstration sur place pour les encourager à
                participer. 
            </li>
            <li class="mt-8">
                <strong>Prévoir l’installation à l’avance :</strong> <br/> <br/>
                Veillez à nous donner accès au lieu plusieurs heures avant l’événement. Cela
                garantit une installation soignée et un rendu optimal pour vos invités.
            </li>
        </ul>

        <h2 class="title_base text-left">2. Personnalisez votre expérience avec des accessoires</h2>
            <h3 class="p_base text-2xl"><strong>Sélectionner des accessoires en lien avec le thème</strong></h3>
            <p class="p_base">
                Les accessoires sont indispensables pour ajouter une touche amusante et personnalisée à
                votre <a href="{{ route('mariage') }}" class="text-color-blue-sky">mariage</a>. Couronnes, lunettes, pancartes, ou encore accessoires liés au thème de
                votre événement (mariage, soirée tropicale, etc.) : tout est permis pour rendre l’expérience 
                encore plus mémorable.
            </p>

            <img 
                src="{{ asset('images/blog/article1/2.jpg') }}" 
                alt="Invités utilisant des accessoires autour du Booth." 
                class="w-auto rounded-lg mx-auto"
            >

            <h3 class="p_base text-2xl"><strong>Privilégier la qualité pour un rendu optimal</strong></h3>
            <p class="p_base">
                Optez pour des accessoires robustes et visuellement attractifs. Des objets de mauvaise 
                qualité risquent de casser ou de ne pas bien apparaître sur les vidéos. Pensez également à 
                éviter les matériaux brillants qui pourraient créer des reflets indésirables sous les leds. 
            </p>

            <h2 class="title_base text-left">3. Misez sur l’interactivité pour captiver vos invités</h2>
            <h3 class="p_base text-2xl"><strong>Proposez des animations ou challenges amusants</strong></h3>
            <p class="p_base">
                Faites de votre 360 vidéobooth un véritable point d’attraction. Lancez des défis créatifs à vos 
                invités : poses synchronisées, danses en groupe ou scènes humoristiques. Ces animations 
                encourageront tout le monde à participer et à se lâcher devant la caméra.
            </p>
            <h3 class="p_base text-2xl"><strong>Encouragez le partage sur les réseaux sociaux</strong></h3>
            <p class="p_base">
                Ajoutez une station de partage directement reliée au Booth pour permettre à vos invités de 
                récupérer et partager leurs vidéos instantanément. Un hashtag dédié à l’événement est 
                également une excellente idée pour regrouper tous les contenus sur Instagram, TikTok ou 
                Facebook. 
            </p>

            <h2 class="title_base text-left">4. Collaborez avec un prestataire expérimenté</h2>
            <h3 class="p_base text-2xl"><strong>Vérifiez les avis clients avant de réserver</strong></h3>
            <p class="p_base">
                Choisir un bon prestataire est la clé d’un événement réussi. Prenez le temps de lire les avis 
                en ligne et demandez des recommandations autour de vous. Un prestataire fiable aura 
                l’expérience nécessaire pour anticiper les imprévus et garantir une prestation de qualité. 
            </p>
            <h3 class="p_base text-2xl"><strong>Demandez une démonstration avant l’événement</strong></h3>
            <p class="p_base">
                Avant de signer, demandez à voir le 360 vidéobooth en action. Une démonstration vous 
                permettra de vérifier la fluidité des vidéos, la qualité des équipements et l’expérience 
                utilisateur. Cela évitera les mauvaises surprises le jour J. 
            </p>

            <h2 class="title_base text-left">5. Assurez une organisation sans failles le jour J</h2>

            <img 
                src="{{ asset('images/blog/article1/3.jpg') }}" 
                alt="Technicien aidant des invités à utiliser le Booth." 
                class="w-auto rounded-lg mx-auto"
            >

            <h3 class="p_base text-2xl"><strong>Prévoir une assistance technique sur place</strong></h3>
            <p class="p_base">
                Même avec les meilleurs équipements, un imprévu technique peut toujours arriver. 
                Assurez-vous que votre prestataire propose une assistance sur place pour résoudre les 
                éventuels problèmes rapidement.
            </p>
            <h3 class="p_base text-2xl"><strong>Communiquez clairement avec votre prestataire</strong></h3>
            <p class="p_base">
                Une communication fluide avec votre prestataire est essentielle pour éviter tout malentendu. 
                Partagez toutes les informations clés en amont, comme l’heure d’arrivée, le lieu exact 
                d’installation et les contraintes spécifiques de votre événement. Si des changements de 
                dernière minute surviennent, informez-nous dès que possible pour que nous puissions nous 
                adapter. Une bonne collaboration garantit une expérience fluide pour vos invités. 
            </p>
            <h3 class="p_base text-2xl"><strong>Réussissez votre animation 360 Vidéo Booth avec ces astuces</strong></h3>
            <p class="p_base">
                Le 360 Vidéo Booth est une animation phare qui transforme chaque événement en un 
                moment inoubliable. Avec ces 5 astuces, vous serez prêt à offrir à vos invités une 
                expérience unique et mémorable. Alors, prêt à faire le buzz ? <a href="{{ route('devis') }}" class="text-color-blue-sky">Réservez votre 360 Vidéo 
                    Booth dès maintenant</a> pour surprendre vos invités et créer des souvenirs qui dureront toute 
                une vie !
            </p>

            <faq :faqs="{{ json_encode([
                [
                    "question" => "Combien de personnes peuvent participer à une session sur le 360 Vidéo Booth ?",
                    "answer" => "Il est possible de capturer jusqu'à 2 à 4 personnes en même temps, selon l’espace disponible et le type de vidéo que vous souhaitez créer.",
                ],
                [
                    "question" => "Est-ce que le 360 Vidéo Booth est adapté pour tous les types d’événements ?",
                    "answer" => "Oui, le 360 Vidéo Booth est idéal pour une variété d’événements : mariages, anniversaires, événements d’entreprise, soirées, etc. Il s’adapte à toutes les occasions pour divertir vos invités.",
                ],
                [
                    "question" => "Les vidéos prises avec le 360 Vidéo Booth sont-elles disponibles immédiatement ?",
                    "answer" => "Oui, les vidéos peuvent être partagées instantanément via une station de partage ou envoyées par e-mail et SMS pour que vos invités puissent les récupérer facilement.",
                ],
            ]) }}"></faq>
    </div>
    
</div>
@endsection
