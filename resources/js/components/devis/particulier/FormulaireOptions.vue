<template>
  <section class="min-h-screen w-full bg-color-dark p-4 md:p-6 lg:p-8 gap-20 flex flex-col items-center justify-center lg:items-start">
    
    <!-- OPTIONS -->
    <div class="flex flex-col gap-12 w-full md:w-4/5 lg:w-1/2">
      <h1 class="title_base lg:text-3xl text-white whitespace-nowrap">Choisissez vos options</h1>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-6">
        <div 
          v-for="(option, index) in filteredOptions" 
          :key="index"  
          class="flex flex-col gap-2 bg-white rounded-xl p-2 w-[300px] h-[150px] mx-auto"
        >
          <div class="flex items-center gap-2">
            <div class="flex-1 flex flex-col h-full">
              <h3 class="title_base text-black text-left text-sm">{{ option.name }}</h3>
              <p class="p_white text-black text-left text-xs cursor-pointer">
                {{ truncatedText(option.text) }}
                <span v-if="option.text.length > maxTextLength" @click="openModal(option)" class="text-color-blue-sky cursor-pointer"> Lire plus</span>
              </p>
            </div>
            <img :src="asset(option.imagePc)" :alt="option.name" class="rounded-xl h-full object-cover" />
          </div>
          <div class="flex items-center justify-between">
            <p class="p_white text-color-blue-sky text-xl">
              {{ getPackNameForOption(option) ? `${getPackNameForOption(option)}` : `${option.price}€` }}
            </p>
            <button
              :class="[
                'text-xl py-0.5 px-8 rounded transition-all text-white font-bold',
                isOptionInCart(option) ? 'bg-color-green' : 'bg-color-blue-sky',
                getPackNameForOption(option) ? 'bg-color-green cursor-not-allowed' : 'bg-color-blue-sky'
                ]"
                :disabled="getPackNameForOption(option)"
                @click="toggleOption(option)"
            >
            {{ getPackNameForOption(option) || isOptionInCart(option)  ? 'Ajoutée' : 'Ajouter' }}
          </button>
          </div>
        </div>
      </div>
    </div>

    <!-- PACKS -->
    <div class="flex flex-col gap-12 w-full lg:w-1/2 w-1/2">
      <h1 class="title_base lg:text-3xl text-white whitespace-nowrap">Choisissez vos packs</h1>
      <div class="grid grid-cols-1 gap-y-16 gap-x-6">
        <div 
          v-for="(pack, index) in filteredPacks" 
          :key="index"  
          class="flex flex-col gap-2 mx-auto relative"
        >
          <div class="flex items-center gap-2 relative">
            <div v-if="index === 1"  class="
                    absolute top-0 left-1/2 -translate-x-1/2
                    flex items-center justify-center
                    border-4 text-xl text-white
                    border-white rounded-xl font-arimo font-bold bg-color-blue-sky
                    py-0.5 pr-2
                ">
                    <picture>
                        <source media="(min-width: 1440px)" :srcset="asset('images/icones/recommandation/pc.png')">
                        <source media="(min-width: 820px)" :srcset="asset('images/icones/recommandation/tablet.png')">
                        <img :src="asset('images/icones/recommandation/mobile.png')" alt="Recommandé" />
                    </picture>
                    Best-Seller
                </div>
            <img :src="asset(pack.imagePc)" :alt="pack.name" class="rounded-xl h-full object-cover" />

            <button
              :class="[
                'absolute border-solid border-2 border-black bottom-0 left-1/2 -translate-x-1/2 translate-y-1/2 text-3xl py-1 px-4 rounded-xl transition-all button_base',
                // Si c'est le pack 2 (index === 1) et qu'il n'est pas dans le panier
                index === 1 && !isPackInCart(pack) ? 'bg-white text-black' : '',
                // Si c'est le pack 2 et qu'il est dans le panier
                index === 1 && isPackInCart(pack) ? 'bg-color-green text-white' : '',
                // Si c'est le pack 1 ou 3 (index !== 1) et qu'il n'est pas dans le panier
                index !== 1 && !isPackInCart(pack) ? 'bg-color-blue-sky text-white' : '',
                // Si c'est le pack 1 ou 3 et qu'il est dans le panier
                index !== 1 && isPackInCart(pack) ? 'bg-color-green text-white' : ''
              ]"
              @click="togglePack(pack)"
            >
            {{ isPackInCart(pack) ? 'Ajouté' : 'Ajouter'}}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- MODAL OPTION -->
    <div v-if="showModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
      <div class="bg-white rounded-xl p-4 w-[300px] md:w-[600px] h-auto mx-auto flex flex-col gap-2">
        <div class="flex items-center gap-2">
          <div class="flex-1 flex flex-col">
            <h3 class="title_base text-black text-left text-sm">{{ selectedOptionModal.name }}</h3>
            <p class="p_white text-black text-left text-xs">
              {{ selectedOptionModal.text }}
            </p>
          </div>
          <img :src="asset(selectedOptionModal.imagePc)" :alt="selectedOptionModal.name" class="rounded-xl h-full object-cover" />
        </div>
        <div class="flex items-center justify-between mt-2">
          <p class="p_white text-color-blue-sky text-3xl">{{ selectedOptionModal.price }}€</p>
          <button @click="closeModal" class="button_base text-xl py-0.5 px-8 rounded">Fermer</button>
        </div>
      </div>
    </div>

    <!-- COMMANDE  -->
    <div class="lg:fixed lg:top-12 lg:right-40 lg:w-1/4 flex flex-col gap-8">
      <div class="bg-white border-solid border-4 border-color-blue-sky rounded-md text-center p-4">
        <h3 class="title_base text-xl mb-4">Détails de la commande</h3>
        <p class="p_white text-sm text-black text-left">Date : {{ formattedEventDate }} </p>
        <hr class="w-full border-solid border-1.5 border-color-blue-sky my-2">
        
         <!-- Borne sélectionnée et formule avec le prix aligné à droite -->
          <div class="flex justify-between items-center mb-2">
              <p class="p_white text-sm text-black text-left font-bold">{{ cart.borne.name }} - {{ cart.formule.name }}</p>
              <p class="p_white text-sm text-black font-bold">{{ cart.formule.price }} €</p>
          </div>

        <hr class="w-full border-solid border-1.5 border-color-blue-sky my-2">
        
        <p class="p_white text-sm text-black text-left mb-2 text-color-blue-sky">Options</p>

        <!-- Pack dans le panier -->
        <div v-if="cart.packs.length" v-for="(pack, index) in cart.packs" :key="index" class="flex flex-col justify-center mb-2">
          <!-- Pack Header (avec flèche, nom, prix, et suppression) -->
          <div class="flex justify-between items-center mb-1">
            <!-- Section avec la flèche et le nom du pack -->
            <div class="flex justify-center items-center gap-1">
              <button @click="togglePackOptions(index)" class="cursor-pointer">
                <!-- Flèche pour ouvrir/fermer les options -->
                <span v-if="pack.isOpen">⬆️</span>
                <span v-else>⬇️</span>
              </button>
              <!-- Nom du pack -->
              <p class="p_white text-xs text-black">{{ pack.name }}</p>

              <button @click="removePack(pack)" class="text-black font-bold cursor-pointer text-center">x</button>
            </div>

            <!-- Section avec le prix et le bouton de suppression -->
            <div class="flex items-center gap-2">
              <!-- Prix du pack -->
              <p class="p_white text-xs text-black">{{ pack.price }} €</p>
              <!-- Bouton de suppression -->
            </div>
          </div>

          <!-- Liste des options (visible si le pack est ouvert) -->
          <ul v-if="pack.isOpen" class="pl-4 p_white text-xs text-black pl-9 text-left list-disc list-inside">
            <li v-for="(option, i) in pack.options" :key="i">{{ option }}</li>
          </ul>
        </div>

        <!-- Options dans le panier -->
        <div v-if="cart.options.length" v-for="(option, index) in cart.options" :key="index" class="flex justify-between items-center mb-1">
          <div class="flex items-center gap-2">
            <p class="p_white text-xs text-black text-left">{{ option.name }}</p>
            <button @click="removeOption(option)" class="text-black font-bold cursor-pointer">x</button>
          </div>
          <p class="p_white text-xs text-black">{{ option.price }} €</p>
        </div>
        
        <hr class="w-full border-solid border-1.5 border-color-blue-sky my-2">
        <p class="p_white text-md text-black text-left text-color-blue-sky">Total : {{ totalPrice }} €</p>
      </div>

      <div class="bg-white rounded-md text-center p-4 flex flex-col gap-4">
        <h3 class="title_base text-black text-xl mb-4">Contactez-nous</h3>
        <p>Des questions ou des commentaires ? Besoin d’aide ?</p>
        <p>Appelez-nous au 07.84.86.71.81 ou envoyez-nous un email à contact@soboothparis.com</p>
      </div>

      <button @click="goToNextStep" class="button_base">Continuer ></button>
 
    </div>
  </section>
</template>

<script setup>
import { ref, defineProps, computed } from 'vue';

const emit = defineEmits(["goToNext"]);

const props = defineProps({
  borne: {
    type: Object,
    required: true
  },
  formule: {
    type: Object,
    required: true
  },
  eventDetails: {
    type: Object,
    required: true
  }
});

const asset = (path) => {
  const baseUrl = window.location.origin;
  return `${baseUrl}/${path}`;
};

// Longueur maximale du texte avant de tronquer
const maxTextLength = 85;

// Fonction pour tronquer le texte et ajouter "Lire plus"
const truncatedText = (text) => {
  if (text.length > maxTextLength) {
    return text.substring(0, maxTextLength) + '...';
  }
  return text;
};

const showModal = ref(false);
const selectedOptionModal = ref({});

// Ouvrir la modal avec l'option sélectionnée
const openModal = (option) => {
  selectedOptionModal.value = option;
  showModal.value = true;
};

// Fermer la modal
const closeModal = () => {
  showModal.value = false;
};

const months = [
  'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
  'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'
];

const formattedEventDate = computed(() => {
  const [year, month, day] = props.eventDetails.eventDate.split('-');
  return `${parseInt(day)} ${months[parseInt(month) - 1]} ${year}`;
});

/*
const toggleOption = (option) => {
  const index = selectedOptions.value.findIndex(opt => opt.name === option.name);
  if (index === -1) {
    selectedOptions.value.push(option);
  } else {
    selectedOptions.value.splice(index, 1);
  }
};

const isOptionSelected = (option) => {
  return selectedOptions.value.some(opt => opt.name === option.name);
};

const removeOption = (option) => {
  const index = selectedOptions.value.findIndex(opt => opt.name === option.name);
  if (index !== -1) {
    selectedOptions.value.splice(index, 1);
  }
};
*/

// Mes options
const options = [
  {
    bornes: ['360 Vidéo Booth', 'Photobooth', 'Miroir Magique'],
    pack: ['Pack Céleste', 'Pack Royale'],
    name: 'Audiobooth',
    imagePc: 'images/devis/options/pc/audiobooth.png',
    text: `Ajoutez une touche émotionnelle à votre événement avec notre Audiobooth !
      Capturez les messages vocaux de vos proches pour les garder à jamais. Un téléphone vintage est installé,
      incitant vos invités à vous laisser un message unique et sincère. Un souvenir émouvant que vous recevrez par email après l’événement.
      Idéal pour les mariages et les anniversaires !`,
    price: 90
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: ['Pack Connectée'],
    name: "Gif/Boomerang",
    imagePc: 'images/devis/options/pc/gif_boomerang.png',
    text: `Animez vos souvenirs !
          Proposez à vos invités
          de créer des gifs ou
          boomerangs en plus
          des photos classiques.
          Un format dynamique
          qui donnera vie à
          chaque moment et que
          vos invités pourront
          facilement partager
          sur les réseaux
          sociaux.
          `,
    price: 30,
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: ['Pack Connectée'],
    name: 'Partage Email',
    imagePc: 'images/devis/options/pc/partage_email.png',
    text: `Personnalisez votre
          expérience ! Si vous
          ne trouvez pas le filtre
          parfait dans notre
          sélection, pourquoi ne
          pas créer le vôtre ?
          Offrez-vous un
          design 100% sur-mesure qui reflète
          votre personnalité et le
          thème de votre
          événement. Nos
          graphistes sont à votre
          écoute pour
          transformer vos idées
          en un template unique,
          chic et mémorable.
          Faites en sorte que
          chaque photo soit à
          votre image !
          `,
    price: 30,
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: ['Pack Royale'],
    name: "Écran d'accueil personnalisé",
    imagePc: 'images/devis/options/pc/ecran_accueil_personnalise.png',
    text: `Surprenez vos invités
          dès leur arrivée avec un écran d’accueil
          personnalisé !
          Prénoms, photo ou
          message spécial,
          chaque détail rendra
          l’expérience unique et
          marquera les esprits
          dès le premier instant.
          Créez un accueil
          inoubliable !
          `,
    price: 30,
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: [],
    name: "Contour Photo sur-mesure",
    imagePc: 'images/devis/options/pc/contour_photo.png',
    text: `Personnalisez votre
          expérience ! Si vous
          ne trouvez pas le filtre
          parfait dans notre
          sélection, pourquoi ne
          pas créer le vôtre ?
          Offrez-vous un
          design 100% sur-mesure qui reflète
          votre personnalité et le
          thème de votre
          événement. Nos
          graphistes sont à votre
          écoute pour
          transformer vos idées
          en un template unique,
          chic et mémorable.
          Faites en sorte que
          chaque photo soit à
          votre image !`,
    price: 30,
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: [],
    name: 'Marque Blanche',
    imagePc: 'images/devis/options/pc/marque_blanche.png',
    text: `Choisissez l'option
          marque blanche pour
          enlever toute mention
          de notre marque sur le
          filtre. Parfait pour les
          mariages, cette option
          vous permet de
          personnaliser chaque
          détail et de mettre en
          avant uniquement ce
          qui compte vraiment :
          votre union et votre
          thème. Offrez à vos
          invités une expérience
          photobooth totalement
          à votre image, sans
          aucune distraction !`,
      price: 30,
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: ['Pack Chic', 'Pack Royale'],
    name: 'Livre d\'or',
    imagePc: 'images/devis/options/pc/livre_or.png',
    text: `Offrez-vous un magnifique livre d’or où vos invités pourront coller leurs photos et vous laisser un mot doux.
      Un souvenir unique que vous pourrez feuilleter encore et encore. Couleurs, papiers et stylos sont fournis
      pour une expérience complète et inoubliable.`,
    price: 70
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: [],
    name: '50 Magnet Photos',
    imagePc: 'images/devis/options/pc/50_magnet_photos.png',
    text: `Nous apportons 50
          magnets photos qui
          s'adaptent
          parfaitement aux
          tirages photo. Non
          seulement ils
          protègent les photos
          de vos invités durant
          l’événement en les
          empêchant de se plier
          ou de se froisser, mais
          vos invités pourront
          également les placer
          directement sur leur
          réfrigérateur en
          rentrant chez eux.`,
    price: 50,
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: ['Pack Chic', 'Pack Royale'],
    name: "Clé Usb",
    imagePc: 'images/devis/options/pc/cle_usb.png',
    text: `Récupérez l’intégralité
          des photos de votre
          événement sur une clé
          USB. Un moyen
          pratique de conserver
          et de partager tous les
          souvenirs capturés lors de cette journée
          inoubliable.`,
    price: 20,
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: ['Pack chic'],
    name: 'Accessoires Premium Mariage',
    imagePc: 'images/devis/options/pc/accessoire_premium_mariage.png',
    text: `Ajoutez une touche
            d’élégance avec
            nos accessoires
            premium spécialement
            conçus pour les
            mariages. Ce pack
            inclut 12 pancartes
            thématiques telles que
            "Mr Right", "Mrs
            Right", "Just Married",
            "New Couple", et "Kiss
            Me", parfaites pour
            immortaliser chaque
            instant avec humour et
            style.`,
    price: 50,
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: [],
    name: 'Format Supplémentaire',
    imagePc: 'images/devis/options/pc/format_supp.png',
    text: `Envie de personnaliser
          encore plus vos
          tirages ? Offrez à vos
          invités la possibilité de
          choisir des formats
          originaux qui sortent
          du traditionnel format
          paysage. Variez les
          plaisirs avec des
          bandelettes
          amusantes, des
          portraits élégants ou
          des compositions
          multi-photos. Chaque
          format supplémentaire
          est au prix de 20€.`,
    price: 20
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: [],
    name: 'Horaire Supplémentaire',
    imagePc: 'images/devis/options/pc/horaire_supp.png',
    text: `Besoin de plus de temps pour profiter pleinement du photobooth ? Ajoutez des heures supplémentaires à
      votre forfait pour prolonger le plaisir et capturer chaque instant jusqu'à la fin de votre événement.
      Parfait pour les soirées qui s’éternisent !`,
    price: 70,
  },  
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: [],
    name: "Temps d'inactivité",
    imagePc: 'images/devis/options/pc/temps_inactivite.png',
    text: `Parfois, il est
            nécessaire de
            suspendre
            temporairement le
            service pour s'adapter
            au programme de
            votre événement.
            Choisissez l'option
            "Temps d'inactivité"
            pour que le
            photobooth soit
            présent sans
            fonctionner, par
            exemple, durant un
            dîner ou une
            présentation.
            `,
    price: 30,
  },
  {
    bornes: ['360 Vidéo Booth'],
    pack: ['Pack Céleste', 'Pack Etoilé', 'Pack Infini'],
    name: 'Cabine LED',
    imagePc: 'images/devis/options/pc/cabine.png',
    text: `Ajoutez une touche de
          style à votre 360
          vidéobooth avec notre
          cabine LED. Elle crée
          une ambiance
          immersive et élégante
          tout en permettant de
          capturer des vidéos de
          haute qualité. Parfaite
          pour impressionner
          vos invités et garantir
          une expérience
          inoubliable !`,
    price: 200,
  }, 
  {
    bornes: ['360 Vidéo Booth'],
    pack: ['Pack Céleste', 'Pack Etoilé', 'Pack Infini'],
    name: 'Télévision intégrée',
    imagePc: 'images/devis/options/pc/tv.png',
    text: `Visionnez en temps
          réel les vidéos
          réalisées sur un écran
          TV accroché à la
          cabine. Idéal pour que
          vos invités puissent
          voir et apprécier leurs
          créations sur grand
          écran, tout en donnant
          une dimension plus
          professionnelle et
          spectaculaire à votre
          événement.
          `,
    price: 100,
  },
  {
    bornes: ['360 Vidéo Booth'],
    pack: ['Pack Céleste', 'Pack Infini'],
    name: 'Station de partage',
    imagePc: 'images/devis/options/pc/station_partage.png',
    text: `La station de partage
          permet de fluidifier le
          passage des invités,
          permettant ainsi de
          faire passer plus de
          personnes. Les invités
          peuvent récupérer
          leurs vidéos en toute
          autonomie via Airdrop,
          SMS, QR code ou
          email directement
          après le tournage.
          .`,
    price: 100,
  },
  {
    bornes: ['360 Vidéo Booth'],
    pack: [],
    name: 'Habillage Extérieur (entreprise)',
    imagePc: 'images/devis/options/pc/50_magnet_photos.png',
    text: `Personnalisez
          l’habillage extérieur de
          votre cabine 360 avec
          des couleurs ou des
          visuels sur mesure.
          Idéal pour intégrer le
          vidéobooth au thème
          de votre événement,
          marquer les esprits et
          renforcer votre image
          de marque pour les
          événements
          professionnels.
          `,
    price: 70,
  },
  {
    bornes: ['360 Vidéo Booth'],
    pack: [],
    name: 'Vidéo Best-Off',
    imagePc: 'images/devis/options/pc/video_bestof.png',
    text: `Recevez une
          compilation des
          meilleurs moments
          filmés lors de votre
          événement. Ce
          montage vidéo
          dynamique inclut les
          extraits les plus drôles
          et les plus
          mémorables de
          chaque invité, le tout
          livré avec une bande
          sonore au choix pour
          un souvenir émouvant.`,
    price: 70,
  },
  {
    bornes: ['360 Vidéo Booth'],
    pack: [],
    name: 'Accessoires Premium',
    imagePc: 'images/devis/options/pc/accessoires_360.png',
    text: `Ajoutez une touche de
            fun avec notre pack
            d’accessoires premium
            : chapeaux, boas,
            lunettes originales et
            autres accessoires
            pour que vos invités
            se sentent comme des
            stars lorsqu’ils
            tournent leur vidéo
            360. Offrez-leur un
            moment de folie et de
            créativité !`,
    price: 50,
  },
  {
    bornes: ['360 Vidéo Booth'],
    pack: [],
    name: 'Marque Blanche',
    imagePc: 'images/devis/options/pc/marque_blanche_360.png',
    text: `Retirez toute mention
          de notre marque pour
          un vidéobooth 360
          totalement personnalisé à l’image
          de votre entreprise ou
          de votre événement.
          Idéal pour les agences
          ou les entreprises
          souhaitant mettre en
          avant leur propre
          image.`,
    price: 30,
  },
  {
    bornes: ['360 Vidéo Booth'],
    pack: [],
    name: "Temps d'inactivté",
    imagePc: 'images/devis/options/pc/temps_inactivite.png',
    text: `Vous avez un dîner ou
            une présentation
            pendant l’événement ?
            Choisissez l’option
            "Temps d’inactivité"
            pour que le 360 vidéo
            booth soit présent
            sans filmer. L’équipe
            reste sur place mais le
            service est
            temporairement
            interrompu selon votre
            planning.
            `,
    price: 30,
  },
  {
    bornes: ['360 Vidéo Booth'],
    pack: [],
    name: "Clé USB",
    imagePc: 'images/devis/options/pc/cle_usb.png',
    text: `Repartez avec tous les
          fichiers vidéo capturés
          lors de l’événement
          sur une clé USB . Un
          moyen pratique de
          conserver et de
          partager facilement
          chaque moment, tout
          en évitant de
          télécharger chaque
          vidéo individuellement.`,
    price: 20,
  },
  {
    bornes: ['360 Vidéo Booth'],
    pack: [],
    name: "Pistollet à billet",
    imagePc: 'images/devis/options/pc/50_magnet_photos.png',
    text: `Ajoutez une touche
          spectaculaire à vos
          vidéos 360 avec notre
          pistolet à billets. Créez
          un effet unique et
          amusant pour des
          vidéos originales qui
          surprendront vos
          invités. Un accessoire
          qui garantit des rires et
          des scènes
          mémorables !`,
    price: 20,
  }
];

//Mes packs
const packs = [
  {
    name: 'Pack Connecté',
    bornes: ['Photobooth', 'Miroir Magique'],
    imagePc: 'images/devis/packs/photobooth/pc/connecte.png',
    options: ['Partage Email', 'Gif/Boomerang'],
    price: 49,
  },
  {
    name: 'Pack Chic',
    bornes: ['Photobooth', 'Miroir Magique'],
    imagePc: 'images/devis/packs/photobooth/pc/chic.png',
    options: ['Accessoires Premium Mariage', "Livre d'or", 'Clé Usb'],
    price: 99,
  },
  {
    name: 'Pack Royale',
    bornes: ['Photobooth', 'Miroir Magique'],
    imagePc: 'images/devis/packs/photobooth/pc/royale.png',
    options: ['Audiobooth', "Livre d'or", "Écran d'accueil personnalisé", "Clé Usb"],
    price: 149
  },
  
  {
    name: 'Pack Etoilé',
    bornes: ['360 Vidéo Booth'],
    imagePc: 'images/devis/packs/360video/pc/etoile.png',
  },
  {
    name: 'Pack Celeste',
    bornes: ['360 Vidéo Booth'],
    imagePc: 'images/devis/packs/360video/pc/celeste.png',
  },
  {
    name: 'Pack Infini',
    bornes: ['360 Vidéo Booth'],
    imagePc: 'images/devis/packs/360video/pc/infini.png',
  }
]

//Sélectionne les options en fonction de la borne sélectionné
const filteredOptions = computed(() => {
  return options.filter(option => option.bornes.includes(props.borne.name));
});

//Sélectionne les packs en fonction de la borne sélectionné
const filteredPacks = computed(() => {
  return packs.filter(pack => pack.bornes.includes(props.borne.name));
})

//Le panier qui contiendra le contenu de nos options et nos packs
/*
Quand on arrive sur ce composant, l'

utilisateur à déjà choisit une borne et une formule avec un prix reçu dans les props:

 - Ajouter dans le cart la borne et la formule sélectionné avec son prix

Scénarios pour les options : 
 - L'utilisateur ajoute une option en cliquant sur le bouton ajouté: 
    - Change le background du bouton de l'option en vert et le texte en "ajoutée"
    - Ajoute l'option dans la variable cart
  - L'utilisateur supprime une option en cliquant sur le bouton vert "ajoutée"
    - Reinitialise le bouton de base
    - supprime l'option de la variable cart
    
Scénarios pour les packs:
  - L'utilisateur ajoute un pack:
    - Cherche les options contenu dans le pack et les supprimme du cart
    - Change les textes du prix des options contenu dans le pack en mettant le nom du pack (car l'option est choisi dans le pack ce n'est donc plus le prix individuel)
    - Change le background du bouton de l'option en vert et le texte en "ajoutée"
    - Ajoute dans le cart le pack et ses options 
- L'utilisateur supprime un pack:
    - Cherche les options contenu dans le pack et réafficher le prix et réinitialsier le bouton des options
    - Supprime dans le cart le pack et ses options

Scénéarios pour le cart:
 - Afficher distinctement les packs et les options :
    - Les packs: 
        - Doit afficher le nom du pack ainsi que ses options en liste mais avec le prix du pack
        - Possibilité pour l'utisateur d'ouvrir ou fermer la liste du pack
        - Possibilité pour l'utilisateur de supprimer un pack avec ses options du cart avec une croix

    - Les options: 
        - Doit afficher le nom l'option ainsi avec le prix prix
        - Possibilité pour l'utisateur d'ouvrir ou fermer la liste du pack
        - Possibilité pour l'utilisateur de supprimer une option du cart avec une croix
  
  - Afficher le prix total du panier en calculant le prix des bornes, des packs et des options
*/
const cart = ref({
  borne: props.borne,
  formule: props.formule,
  options: [],
  packs: [],
});

//OPTIONS
const toggleOption = (option) => {
  const index = cart.value.options.findIndex(opt => opt.name === option.name)

  if (index === -1) {
    cart.value.options.push(option)
  } else {
    cart.value.options.splice(index, 1)
  }
}

const isOptionInCart = (option) => {
  return cart.value.options.some(opt => opt.name === option.name)
}

const getPackNameForOption = (option) => {
  const packFound = cart.value.packs.find(pack => {
    // Vérifie si le tableau de chaînes de caractères (noms des options) contient le nom de l'option
    return pack.options.includes(option.name);
  });
  return packFound ? packFound.name : null; // Renvoie le nom du pack ou null si l'option n'est dans aucun pack
};

const removeOption = (option) => {
  const index = cart.value.options.findIndex(opt => opt.name === option.name)

  if (index !== -1) {
    cart.value.options.splice(index, 1)
  }
}

//PACKS
const togglePack = (pack) => {
  const packIndex = cart.value.packs.findIndex(p => p.name === pack.name)

  if (packIndex === -1) {
    //Supprimer les options du panier qui sont dans le pack
    pack.options.forEach(packOptionName => {
      
      const optionIndex = cart.value.options.findIndex(opt => opt.name === packOptionName)

      if (optionIndex !== -1) {
        cart.value.options.splice(optionIndex, 1)
      }
    })
    cart.value.packs.push(pack)
  } else {
    cart.value.packs.splice(packIndex, 1)
    console.log(cart.value.packs.slice(packIndex, 1))
  }
}

// Fonction pour ouvrir ou fermer la liste des options d'un pack
const togglePackOptions = (index) => {
  cart.value.packs[index].isOpen = !cart.value.packs[index].isOpen;
};

const isPackInCart = (pack) => {
  return cart.value.packs.some(p => p.name === pack.name)
}

const removePack = (pack) => {
  const packIndex = cart.value.packs.findIndex(p => p.name === pack.name)

  if (packIndex !== -1) {
    cart.value.packs.splice(packIndex, 1)
  }
}

const totalPrice = computed(() => {
  let total = props.formule.price;

  cart.value.options.forEach(option => {
    total += option.price;
  });

  cart.value.packs.forEach(pack => {
    total += pack.price;
  });
  return total;
});

const goToNextStep = (event) => {
  console.log('GO TO NEXT STEP', cart.value)
  emit('goToNext', cart.value)
}
</script>
