<template>
    <section class="flex flex-col items-center justify-center min-h-screen w-full bg-color-dark p-4 md:p-6 lg:p-8 gap-y-sm md:gap-y-base lg:gap-y-pc">
      <h1 class="title_base lg:text-3xl text-white whitespace-nowrap">Choisissez votre borne</h1>
  
      <!-- Images des bornes -->
      <div class="flex flex-col md:flex-row gap-12">
        <div
          v-for="(borne, index) in bornes"
          :key="index"
          class="flex flex-col"
        >
          <div
            class="relative w-full h-auto cursor-pointer"
            @click="selectBorne(borne)"
          >
            <picture>
              <source media="(min-width: 1440px)" :srcset="asset(borne.pcImage)">
              <source media="(min-width: 820px)" :srcset="asset(borne.tabletImage)">
              <img
                class="rounded-3xl border-solid"
                :class="selectedBorne.name === borne.name ? 'border-4 border-color-blue-sky' : 'border-2 border-white'"
                :src="asset(borne.mobileImage)"
                :alt="borne.alt"
              >
            </picture>
            <button class="
              absolute bottom-0 left-1/2 -translate-x-1/2 translate-y-1/2
              py-2 px-8 text-xl rounded-xl
              button_base"
            >
              Sélectionner
            </button>
          </div>
        </div>
      </div>
  
      <h2 class="title_base lg:text-3xl text-white whitespace-nowrap mt-8">Choisissez votre formule</h2>
  
      <!-- Boutons du menu des bornes -->
      <div class="flex justify-center mt-4">
        <div class="bg-white rounded-full flex">
        <button
            v-for="(borne, index) in bornes"
            :key="index"
            @click="selectBorne(borne)"
            :class="[
            'p_white text-xs md:text-xl py-4 px-4 rounded-full transition-all duration-300 font-sf-pro-display',
            selectedBorne.name === borne.name ? 'bg-color-blue-sky text-white' : 'text-color-black'
            selectedBorne.name === borne.name ? 'bg-color-blue-sky text-white' : 'text-color-black'
            ]"
        >
            {{ borne.name }}
        </button>
        </div>
      </div>

      <!-- Formules associées à la borne sélectionnée -->
      <div v-if="getFormulesForSelectedBorne" class="flex flex-col md:flex-row gap-14 mt-4">
          <div
            v-for="(formule, index) in getFormulesForSelectedBorne"
            :key="index"
            class="flex flex-col"
          >
            <div @click="addBorneAndFormuleToCart(selectedBorne, formule)" class="relative w-full h-auto cursor-pointer relative">
              
              <div v-if="index > 1"  class="
                  absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2
                  flex items-center justify-center
                  border-4 text-lg
                  border-red-800 rounded-2xl font-arimo font-bold bg-white
                  py-0.5
                  w-4/5
              ">
                  <picture>
                      <source media="(min-width: 1440px)" :srcset="asset('images/icones/recommandation/pc.png')">
                      <source media="(min-width: 820px)" :srcset="asset('images/icones/recommandation/tablet.png')">
                      <img :src="asset('images/icones/recommandation/mobile.png')" alt="Recommandé" />
                  </picture>
                  Best-Seller
              </div>
              
              <picture>
                <source media="(min-width: 820px)" :srcset="asset(formule.pcImage)">
                <img
                  class="rounded-3xl w-full"
                  :src="asset(formule.mobileImage)"
                  :alt="formule.name"
                >
              </picture>
              
              <!-- Regroupement du prix et du bouton dans la même div -->
              <div
                  :class="[
                      'absolute bottom-0 left-0 p_white w-full text-center flex flex-col items-center ',
                      index < 2 ? 'text-color-black' : 'text-white'
                  ]" 
              >
                <div class="text-4xl">{{ formule.price }}€</div>
                <button
                  :class="[ 
                    'w-4/6 mt-4 py-1 px-4 rounded-md transition-all duration-300 mb-6',
                    index < 2 ? 'bg-black text-white' : 'bg-white text-black'
                  ]"
                  @click.stop="addBorneAndFormuleToCart(selectedBorne, formule)"
                >
                  Choisir
                </button>
              </div>
            </div> 
          </div>
      </div>                    
    </section>
</template>
  
<script setup>
  import { ref, computed } from 'vue';

  import { useCartStore } from '@/devis/particulier/stores/cart'

  const cartStore = useCartStore()
  const { addBorne } = cartStore
  
  const emit = defineEmits(['goToNext']);  

    const bornes = [
        {
            name: "Photobooth",
            pcImage: 'images/devis/bornes/photobooth/pc/1.png',
            tabletImage: 'images/devis/bornes/photobooth/tablet/1.png',
            mobileImage: 'images/devis/bornes/photobooth/mobile/1.png',
            alt: "Photobooth",
            formules: [
                { 
                    name: "Formule Essential", 
                    name: "Formule Essential", 
                    pcImage: 'images/devis/bornes/photobooth/formules/essential/pc/1.png', 
                    mobileImage: 'images/devis/bornes/photobooth/formules/essential/mobile/1.png',
                    duree: 3,
                    price: 369,
                    discountPrice: 229,
                },
                { 
                    name: "Formule Golden", 
                    name: "Formule Golden", 
                    pcImage: 'images/devis/bornes/photobooth/formules/golden/pc/1.png', 
                    mobileImage: 'images/devis/bornes/photobooth/formules/golden/mobile/1.png',
                    duree: 4,
                    price: 449,
                    discountPrice: 249,
                },
                { 
                    name: "Formule Prestique",
                    name: "Formule Prestique",
                    pcImage: 'images/devis/bornes/photobooth/formules/prestige/pc/1.png',
                    mobileImage: 'images/devis/bornes/photobooth/formules/prestige/mobile/1.png',
                    duree: 5,
                    price: 499,
                    discountPrice: 299,
                }
            ]
        },
        {
            name: "Miroir Magique",
            pcImage: 'images/devis/bornes/miroir/pc/1.png',
            tabletImage: 'images/devis/bornes/miroir/tablet/1.png',
            mobileImage: 'images/devis/bornes/miroir/mobile/1.png',
            alt: "Miroir Magique",
            formules: [
                { 
                    name: "Formule Essential",
                    name: "Formule Essential",
                    pcImage: 'images/devis/bornes/miroir/formules/essential/pc/1.png',
                    mobileImage: 'images/devis/bornes/miroir/formules/essential/mobile/1.png',
                    price: 499,
                    discountPrice: 329,
                    duree: 3,
                },
                { 
                    name: "Formule Golden",
                    name: "Formule Golden",
                    pcImage: 'images/devis/bornes/miroir/formules/golden/pc/1.png',
                    mobileImage: 'images/devis/bornes/miroir/formules/golden/mobile/1.png',
                    price: 549,
                    discountPrice: 349,
                    duree: 4,
                },
                { 
                    name: "Formule Prestique",
                    name: "Formule Prestique",
                    pcImage: 'images/devis/bornes/miroir/formules/prestige/pc/1.png',
                    mobileImage: 'images/devis/bornes/miroir/formules/prestige/mobile/1.png',
                    price: 599,
                    discountPrice: 399,
                    duree: 5,
                }
            ]
        },
        {
            name: "360 Vidéobooth",
            name: "360 Vidéobooth",
            pcImage: 'images/devis/bornes/360video/pc/1.png',
            tabletImage: 'images/devis/bornes/360video/tablet/1.png',
            mobileImage: 'images/devis/bornes/360video/mobile/1.png',
            alt: "360 Vidéo Booth",
            formules: [
                { 
                    name: "Formule Essential",
                    name: "Formule Essential",
                    pcImage: 'images/devis/bornes/360video/formules/essential/pc/1.png',
                    mobileImage: 'images/devis/bornes/360video/formules/essential/mobile/1.png',
                    price: 369,
                    duree: 3,
                    discountPrice: 229,
                },
                { 
                    name: "Formule Golden",
                    name: "Formule Golden",
                    pcImage: 'images/devis/bornes/360video/formules/golden/pc/1.png',
                    mobileImage: 'images/devis/bornes/360video/formules/golden/mobile/1.png',
                    price: 449,
                    discountPrice: 249,
                    duree: 4,
                },
                { 
                    name: "Formule Prestique",
                    name: "Formule Prestique",
                    pcImage: 'images/devis/bornes/360video/formules/prestige/pc/1.png',
                    mobileImage: 'images/devis/bornes/360video/formules/prestige/mobile/1.png',
                    price: 499,
                    discountPrice: 299,
                    duree: 5,
                }
            ]
        }
    ];
  
  const selectedBorne = ref(bornes[0]); // Sélection par défaut

  const selectBorne = (borne) => {
    selectedBorne.value = borne;
  };

  const getFormulesForSelectedBorne = computed(() => {
    const borne = bornes.find(b => b.name === selectedBorne.value.name);
    return borne ? borne.formules : null;
  });

  // Fonction JavaScript pour simuler la fonction asset() de Laravel
  const asset = (path) => {
  const baseUrl = window.location.origin;
  return `${baseUrl}/${path}`;
  };

  const addBorneAndFormuleToCart = (borneSelected, formuleSelected) => {  
    addBorne({ 
      borne: borneSelected,
      formule: formuleSelected,
      options: [],
      packs: []
    });

    emit('goToNext')
  };
</script>
  