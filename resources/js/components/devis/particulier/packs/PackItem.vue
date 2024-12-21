<template>
    <div class="flex flex-col gap-2 mx-auto relative">
      <div class="flex items-center gap-2 relative">
        <div v-if="isBestSeller" class="absolute top-0 left-1/2 -translate-x-1/2 flex items-center justify-center border-4 text-xl text-white border-white rounded-xl font-arimo font-bold bg-color-blue-sky py-0.5 pr-2">
          <picture>
            <source media="(min-width: 1440px)" :srcset="asset('images/icones/recommandation/pc.png')" />
            <source media="(min-width: 820px)" :srcset="asset('images/icones/recommandation/tablet.png')" />
            <img :src="asset('images/icones/recommandation/mobile.png')" alt="Recommandé" />
          </picture>
          Best-Seller
        </div>
        <img :src="asset(pack.imagePc)" :alt="pack.name" class="rounded-xl h-full object-cover" />
        <button
          :class="buttonClasses"
          @click="togglePack(pack)"
        >
          {{ isPackInCart(pack) ? 'Ajouté' : 'Ajouter' }}
        </button>
      </div>
    </div>
  </template>
  
  <script setup>
  import { computed } from 'vue';
  import { useCartStore } from '@/devis/particulier/stores/cart';
  
  const props = defineProps({
    pack: Object,
    index: Number,
  });
  
  const cartStore = useCartStore();
  const { isPackInCart, togglePack } = cartStore;
  
  // Fonction pour charger les images
  const asset = (path) => {
    const baseUrl = window.location.origin;
    return `${baseUrl}/${path}`;
  };
  
  // Vérification si le pack est un Best-Seller
  const isBestSeller = computed(() => props.index === 1);
  
  // Classes dynamiques du bouton en fonction de l'état du pack
  const buttonClasses = computed(() => {
    const baseClasses = 'absolute border-solid border-2 border-black bottom-0 left-1/2 -translate-x-1/2 translate-y-1/2 text-3xl py-1 px-4 rounded-xl transition-all button_base';
    
    if (props.index === 1) {
      // Si c'est le pack 2 (Best Seller), appliquer des classes différentes
      return `${baseClasses} ${isPackInCart(props.pack) ? 'bg-color-green text-white' : 'bg-white text-black hover:text-white'}`;
    } else {
      // Pour les autres packs
      return `${baseClasses} ${isPackInCart(props.pack) ? 'bg-color-green text-white' : 'bg-color-blue-sky text-white'}`;
    }
  });

</script>
  