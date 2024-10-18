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

              <span v-if="isLimitedQuantityOption(option)" class="text-red-500 text-xs font-bold italic mt-2">Quantité Limitée</span>

            </div>
            <img :src="asset(option.imagePc)" :alt="option.name" class="rounded-xl h-full object-cover" />
          </div>
          <div class="flex items-center justify-between">
            <p class="p_white text-color-blue-sky text-xl">
              {{ getPackNameForOption(option) ? `${getPackNameForOption(option)}` : `${option.price}€` }}
            </p>

            <!-- Incrémenter/Décrémenter la quantité pour Horaire Supplémentaire et Temps d'inactivité -->
            <div v-if="(option.name === 'Horaire Supplémentaire' || option.name === 'Temps d\'inactivité') && !isOptionInCart(option)" class="flex items-center">
              <button 
                @click="decrementQuantity(option)" 
                class="bg-color-blue-sky text-white py-1 px-3 rounded-full border border-color-blue-sky hover:bg-white hover:text-color-blue-sky transition duration-200"
              >
                -
              </button>
              <span class="p_white text-black px-2">{{ getOptionQuantity(option) }}</span>
              <button 
                @click="incrementQuantity(option)" 
                class="bg-color-blue-sky text-white py-1 px-3 rounded-full border border-color-blue-sky hover:bg-white hover:text-color-blue-sky transition duration-200"
              >
                +
              </button>
            </div>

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
      <!-- Détails de la commande -->
      <div class="bg-white border-solid border-4 border-color-blue-sky rounded-md text-center p-4">
        <h3 class="title_base text-xl mb-4">Détails de la commande</h3>
        
        <!-- Date -->
        <p class="p_white text-sm text-black text-left">Date : {{ formattedEventDate }} </p>
    
        <!-- Boucle pour afficher les détails de chaque borne dans le cart -->
        <div v-for="(borneCart, cartIndex) in cart" :key="cartIndex" class="flex flex-col mb-4">
          <hr class="w-full border-solid border-1.5 border-color-blue-sky my-2">

          <!-- Borne sélectionnée et formule avec le prix aligné à droite -->
          <div class="flex justify-between items-center mb-2">
              <p class="p_white text-sm text-black text-left font-bold">{{ borneCart.borne.name }} - {{ borneCart.formule.name }} ({{ borneCart.formule.duree }} heures)</p>
              <p class="p_white text-sm text-black font-bold">{{ borneCart.formule.price }} €</p>
          </div>
          
          <hr class="w-full border-solid border-1.5 border-color-blue-sky my-2">
    
          <!-- Packs pour la borne courante -->
          <p class="p_white text-sm text-black text-left mb-2 text-color-blue-sky">Packs</p>
          <div v-if="borneCart.packs.length" v-for="(pack, packIndex) in borneCart.packs" :key="packIndex" class="flex flex-col justify-center mb-2">
            <!-- Pack Header (avec flèche, nom, prix, et suppression) -->
            <div class="flex justify-between items-center mb-1">
              <div class="flex justify-center items-center gap-1">
                <button @click="togglePackOptions(borneCart.borne.name, packIndex)" class="cursor-pointer">
                  <!-- Flèche pour ouvrir/fermer les options -->
                  <span v-if="pack.isOpen">⬆️</span>
                  <span v-else>⬇️</span>
                </button>
                <!-- Nom du pack -->
                <p class="p_white text-xs text-black">{{ pack.name }}</p>
                <button @click="removePackFromBorne(borneCart.borne.name, pack)" class="text-black font-bold cursor-pointer text-center">x</button>
              </div>
              <!-- Prix du pack -->
              <div class="flex items-center gap-2">
                <p class="p_white text-xs text-black">{{ pack.price }} €</p>
              </div>
            </div>
    
            <!-- Liste des options dans le pack (visible si le pack est ouvert) -->
            <ul v-if="pack.isOpen" class="pl-4 p_white text-xs text-black pl-9 text-left list-disc list-inside">
              <li v-for="(option, i) in pack.options" :key="i">{{ option }}</li>
            </ul>
          </div>
    
          <!-- Options pour la borne courante -->
          <p class="p_white text-sm text-black text-left mb-2 text-color-blue-sky">Options</p>
          <div v-if="borneCart.options.length" v-for="(option, optionIndex) in borneCart.options" :key="optionIndex" class="flex justify-between items-center mb-1">
            <div class="flex items-center gap-2">
              <p class="p_white text-xs text-black text-left">
                {{ option.name }} 
                <span v-if="option.quantity && option.quantity > 1">x{{ option.quantity }}</span>
              </p>
              <button @click="removeOptionFromBorne(borneCart.borne.name, option)" class="text-black font-bold cursor-pointer">x</button>
            </div>
            <p class="p_white text-xs text-black">{{ option.price * (option.quantity || 1) }} €</p>
          </div>
        </div>
    
        <hr class="w-full border-solid border-1.5 border-color-blue-sky my-2">
        
        <!-- Prix total -->
        <p class="p_white text-md text-black text-left text-color-blue-sky">Total : {{ totalPrice }} €</p>
      </div>
    
      <!-- Section de contact -->
      <div class="bg-white rounded-md text-center p-4 flex flex-col gap-4">
        <h3 class="title_base text-black text-xl mb-4">Contactez-nous</h3>
        <p>Des questions ou des commentaires ? Besoin d’aide ?</p>
        <p>Appelez-nous au 07.84.86.71.81 ou envoyez-nous un email à contact@soboothparis.com</p>
      </div>
    
      <!-- Bouton de continuation -->
      <button @click="goToNextStep" class="button_base">Continuer ></button>
    </div>
    
  </section>
</template>

<script setup>
import { ref, computed } from 'vue';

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
  },
  cart: {
    type: Array,
    required: true
  }
});

const isLimitedQuantityOption = (option) => {
  const limitedOptions = {
    'Photobooth': ['50 Magnet Photos', 'Kit Déguisement'],
    'Miroir Magique': ['50 Magnet Photos', 'Kit Déguisement'],
    '360 Vidéobooth': ['Cabine LED', 'Télévision Intégrée', 'Station de partage', 'Audiobooth']
  };
  
  // Vérifier si l'option appartient à une borne avec quantité limitée
  return limitedOptions[props.borne.name]?.includes(option.name) || false;
};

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

// Mes options
const options = [
  // Options pour Photobooth, Miroir Magique et 360 Vidéo Booth
  {
    bornes: ['360 Vidéobooth', 'Photobooth', 'Miroir Magique'],
    pack: ['Pack Céleste', 'Pack Royale'],
    name: 'Audiobooth',
    imagePc: 'images/devis/options/pc/audiobooth.png',
    text: `Ajoutez une touche
          émotionnelle à votre
          événement avec notre
          Audiobooth ! Capturez
          les messages vocaux
          de vos proches pour
          les garder à jamais. Un
          téléphone vintage est
          installé, incitant vos
          invités à vous laisser
          un message unique et
          sincère. Un souvenir
          émouvant que vous
          recevrez par email
          après l’événement.
          Idéal pour les
          mariages et les
          anniversaires !`,
    price: 90,
    order: {
      'Photobooth': 1,
      'Miroir Magique': 1,
      '360 Vidéobooth': 4
    }
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: ['Pack Connectée'],
    name: 'Gif/Boomerang',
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
          sociaux.`,
    price: 30,
    order: {
      'Photobooth': 2,
      'Miroir Magique': 2
    }
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: ['Pack Connectée'],
    name: 'Partage Email',
    imagePc: 'images/devis/options/pc/partage_email.png',
    text: `Facilitez le partage
            des souvenirs avec
            notre option
            connectée. Permettez
            à vos invités d’envoyer
            leurs photos
            directement sur leur
            téléphone par email.
            Ils pourront ainsi les
            poster immédiatement
            sur leurs réseaux
            sociaux préférés.
            `,
    price: 30,
    order: {
      'Photobooth': 3,
      'Miroir Magique': 3
    }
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
    order: {
      'Photobooth': 4,
      'Miroir Magique': 4
    }
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: [],
    name: 'Contour Photo sur-mesure',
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
          votre image !
          `,
    price: 30,
    order: {
      'Photobooth': 5,
      'Miroir Magique': 5
    }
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
    order: {
      'Photobooth': 6,
      'Miroir Magique': 6,
    }
  },
  {
    bornes: ['360 Vidéobooth'],
    pack: [],
    name: 'Marque Blanche',
    imagePc: 'images/devis/options/pc/marque_blanche.png',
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
    order: {
      '360 Vidéobooth': 10
    }
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: ['Pack Chic', 'Pack Royale'],
    name: 'Livre d\'or',
    imagePc: 'images/devis/options/pc/livre_or.png',
    text: `Offrez-vous un
          magnifique livre d’or
          où vos invités pourront
          coller leurs photos et
          vous laisser un mot
          doux. Un souvenir
          unique que vous
          pourrez feuilleter
          encore et encore.
          Couleurs, papiers et
          stylos sont fournis
          pour une expérience
          complète et
          inoubliable.
          `,
    price: 70,
    order: {
      'Photobooth': 7,
      'Miroir Magique': 7
    }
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
          rentrant chez eux.
          `,
    price: 50,
    order: {
      'Photobooth': 8,
      'Miroir Magique': 8
    }
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: ['Pack Chic', 'Pack Royale'],
    name: 'Clé USB',
    imagePc: 'images/devis/options/pc/cle_usb.png',
    text: `Récupérez l’intégralité
          des photos de votre
          événement sur une clé
          USB. Un moyen
          pratique de conserver
          et de partager tous les
          souvenirs capturés lors de cette journée
          inoubliable.
          `,
    price: 20,
    order: {
      'Photobooth': 9,
      'Miroir Magique': 9
    }
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: [],
    name: 'Kit Déguisement',
    imagePc: 'images/devis/options/pc/deguisement.png',
    text: `Lunettes, chapeaux,
            boas en plumes et
            accessoires gonflables
            : tout est réuni pour
            que vos invités se
            lâchent et créent des
            photos mémorables.
            Idéal pour ajouter une
            bonne dose de rire et
            de fantaisie à chaque
            prise de vue !`,
    price: 50,
    order: {
      'Photobooth': 10,
      'Miroir Magique': 10
    }
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: [],
    name: 'Accessoires Premium Thème Mariage',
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
    order: {
      'Photobooth': 11,
      'Miroir Magique': 11
    }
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
          est au prix de 20€.
          `,
    price: 20,
    order: {
      'Photobooth': 12,
      'Miroir Magique': 12
    }
  },
  {
    bornes: ['Photobooth', 'Miroir Magique'],
    pack: [],
    name: 'Horaire Supplémentaire',
    imagePc: 'images/devis/options/pc/horaire_supp.png',
    text: `Besoin de plus de
          temps pour profiter
          pleinement du
          photobooth ? Ajoutez
          des heures
          supplémentaires à
          votre forfait pour
          prolonger le plaisir et
          capturer chaque
          instant jusqu'à la fin
          de votre événement.
          Parfait pour les soirées
          qui s’éternisent !`,
    price: 70,
    order: {
      'Photobooth': 13,
      'Miroir Magique': 13,
    }
  },
  {
    bornes: ['360 Vidéobooth'],
    pack: [],
    name: 'Horaire Supplémentaire',
    imagePc: 'images/devis/options/pc/horaire_supp.png',
    text: `Prolongez le plaisir de
          votre 360 vidéo booth
          ! Ajoutez des heures
          supplémentaires à
          votre forfait pour
          capturer encore plus
          de moments
          inoubliables et laisser
          vos invités s’amuser plus longtemps avec
          cette expérience
          unique.
          `,
    price: 70,
    order: {
      '360 Vidéobooth': 8
    }
  },
  {
    bornes: ['Photobooth', 'Miroir Magique', '360 Vidéobooth'],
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
          présentation.`,
    price: 30,
    order: {
      'Photobooth': 14,
      'Miroir Magique': 14,
    }
  },
  {
    bornes: ['360 Vidéobooth'],
    pack: [],
    name: "Temps d'inactivité",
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
    order: {
      '360 Vidéobooth': 9
    }
  },
  // Options spécifiques pour 360 Vidéo Booth
  {
    bornes: ['360 Vidéobooth'],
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
    order: {
      '360 Vidéobooth': 1
    }
  },
  {
    bornes: ['360 Vidéobooth'],
    pack: ['Pack Céleste', 'Pack Etoilé', 'Pack Infini'],
    name: 'Télévision Intégrée',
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
    order: {
      '360 Vidéobooth': 2
    }
  },
  {
    bornes: ['360 Vidéobooth'],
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
          `,
    price: 100,
    order: {
      '360 Vidéobooth': 3
    }
  },
  {
    bornes: ['360 Vidéobooth'],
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
          un souvenir émouvant.
          `,
    price: 70,
    order: {
      '360 Vidéobooth': 5
    }
  },
  {
    bornes: ['360 Vidéobooth'],
    pack: [],
    name: 'Clé USB',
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
    order: {
      '360 Vidéobooth': 6,
    }
  },
  {
    bornes: ['360 Vidéobooth'],
    pack: [],
    name: 'Accessoires 360',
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
          créativité !
          `,
    price: 50,
    order: {
      '360 Vidéobooth': 7
    }
  },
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
    bornes: ['360 Vidéobooth'],
    imagePc: 'images/devis/packs/360video/pc/etoile.png',
    options: ["Cabine LED", "Télévision Intégrée"],
    price: 269
  },
  {
    name: 'Pack Infini',
    bornes: ['360 Vidéobooth'],
    imagePc: 'images/devis/packs/360video/pc/infini.png',
    options: ["Cabine LED", "Télévision Intégrée", "Station de partage"],
    price: 349

  },
  {
    name: 'Pack Céleste',
    bornes: ['360 Vidéobooth'],
    imagePc: 'images/devis/packs/360video/pc/celeste.png',
    options: ['Audiobooth', "Cabine LED", "Télévision Intégrée", "Station de partage"],
    price: 399
  },
]

//Sélectionne les options en fonction de la borne courante
const filteredOptions = computed(() => {
  // Filtrer les options en fonction de la borne courante
  const optionsForBorne = options.filter(option => option.bornes.includes(props.borne.name));

  // Trier les options en fonction de la propriété 'order' de la borne courante
  return optionsForBorne.sort((a, b) => {
    const orderA = a.order[props.borne.name] || 999; // Utiliser 999 pour les options sans ordre défini
    const orderB = b.order[props.borne.name] || 999;
    return orderA - orderB;
  });
});


//Sélectionne les packs en fonction de la borne courante
const filteredPacks = computed(() => {
  return packs.filter(pack => pack.bornes.includes(props.borne.name));
})

const currentBorneInCart = computed(() => {
  return props.cart.find(borneCart => borneCart.borne.name === props.borne.name) || null;
});

// Ajouter/Supprimer une option de la borne courante dans le panier
const toggleOption = (option) => {
  // Utiliser directement la borne courante à partir de la variable computed
  const optionIndex = currentBorneInCart.value.options.findIndex(opt => opt.name === option.name);

  if (optionIndex === -1) {

    // Ajouter l'option avec la quantité si c'est "Horaire Supplémentaire" ou "Temps d'inactivité"
    const quantity = getOptionQuantity(option);

    // Si l'option n'est pas encore dans la liste, l'ajouter
    currentBorneInCart.value.options.push({ ...option, quantity });
  } else {
    // Sinon, la supprimer de la liste
    currentBorneInCart.value.options.splice(optionIndex, 1);
  }
};

const isOptionInCart = (option) => {
  // Si la borne courante n'existe pas, retourner false immédiatement
  if (!currentBorneInCart.value) return false;

  // Vérifier si l'option existe dans les options de la borne courante
  return currentBorneInCart.value.options.some(opt => opt.name === option.name);
};

const getPackNameForOption = (option) => {
  // Si la borne courante n'existe pas, retourner null immédiatement
  if (!currentBorneInCart.value) return null;

  // Chercher un pack qui contient l'option
  const packFound = currentBorneInCart.value.packs.find(pack => pack.options.includes(option.name));

  // Retourner le nom du pack ou null si non trouvé
  return packFound ? packFound.name : null;
};

// Supprimer une option de la borne courante dans le panier
const removeOptionFromBorne = (borneName, option) => {
  // Chercher la borne dans le cart
  const borne = props.cart.find(borneCart => borneCart.borne.name === borneName);
  
  if (borne) {
    const optionIndex = borne.options.findIndex(opt => opt.name === option.name);

    // Si l'option est trouvée, on la supprime
    if (optionIndex !== -1) {
      borne.options.splice(optionIndex, 1);
    }
  }
};


//PACKS

// Ajouter/Supprimer un pack de la borne courante dans le panier
const togglePack = (pack) => {
  // Utiliser directement la borne courante à partir de la variable computed
  const packIndex = currentBorneInCart.value.packs.findIndex(p => p.name === pack.name);

  if (packIndex === -1) {
    // Supprimer les options du panier qui sont dans le pack
    
    console.log('LE PACK EN QUESTION', pack)
    
    pack.options.forEach(packOptionName => {
      const optionIndex = currentBorneInCart.value.options.findIndex(opt => opt.name === packOptionName);

      if (optionIndex !== -1) {
        currentBorneInCart.value.options.splice(optionIndex, 1);
      }
    });

    // Ajouter le pack au panier de la borne courante
    currentBorneInCart.value.packs.push(pack);
  } else {
    // Si le pack est déjà dans le panier, on le supprime
    currentBorneInCart.value.packs.splice(packIndex, 1);
  }
};

// Fonction pour ouvrir ou fermer la liste des options d'un pack dans la borne courante
const togglePackOptions = (borneName, packIndex) => {
  // Chercher la borne dans le cart
  const borne = props.cart.find(borneCart => borneCart.borne.name === borneName);
  
  if (borne) {
    // Basculer l'état (ouvert/fermé) du pack
    borne.packs[packIndex].isOpen = !borne.packs[packIndex].isOpen;
  }
};


const isPackInCart = (pack) => {
  // Si la borne courante n'existe pas, retourner false immédiatement
  if (!currentBorneInCart.value) return false;

  // Vérifier si le pack existe dans les packs de la borne courante
  return currentBorneInCart.value.packs.some(p => p.name === pack.name);
};

const removePackFromBorne = (borneName, pack) => {
  // Chercher la borne dans le cart
  const borne = props.cart.find(borneCart => borneCart.borne.name === borneName);
  
  if (borne) {
    const packIndex = borne.packs.findIndex(p => p.name === pack.name);

    // Si le pack est trouvé, on le supprime
    if (packIndex !== -1) {
      borne.packs.splice(packIndex, 1);
    }
  }
};

// Stockage des quantités pour les options spécifiques
const optionQuantities = ref({});

// Fonction pour obtenir la quantité d'une option spécifique
const getOptionQuantity = (option) => {
  return optionQuantities.value[option.name] || 1; // Par défaut 1 si non définie
};

// Incrémenter la quantité
const incrementQuantity = (option) => {
  if (option.name === 'Horaire Supplémentaire' || option.name === 'Temps d\'inactivité') {
    optionQuantities.value[option.name] = (optionQuantities.value[option.name] || 1) + 1;
  }
};

// Décrémenter la quantité
const decrementQuantity = (option) => {
  if (option.name === 'Horaire Supplémentaire' || option.name === 'Temps d\'inactivité') {
    const currentQuantity = optionQuantities.value[option.name] || 1;
    if (currentQuantity > 1) {
      optionQuantities.value[option.name] = currentQuantity - 1;
    }
  }
};

const totalPrice = computed(() => {
  let total = 0;

  // Parcourt chaque borne dans le cart
  props.cart.forEach(borneCart => {
    // Ajoute le prix de la formule pour chaque borne
    total += borneCart.formule.price;

    // Ajoute le prix des options de la borne courante
    borneCart.options.forEach(option => {
      const quantity = option.quantity || 1;
      total += option.price * quantity;
    });

    // Ajoute le prix des packs de la borne courante
    borneCart.packs.forEach(pack => {
      total += pack.price;
    });
  });

  return total;
});


const goToNextStep = () => {
  console.log('GO TO OFFER FROM OPTION', props.cart)
  emit('goToNext', props.cart)
}
</script>
