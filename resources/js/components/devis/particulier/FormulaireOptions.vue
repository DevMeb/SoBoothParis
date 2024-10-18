<template>
  <section class="min-h-screen w-full bg-color-dark p-4 md:p-6 lg:p-8 flex flex-col lg:flex-row gap-12 lg:gap-20 items-center lg:items-start justify-start">

    <div class="flex flex-col gap-12 w-full lg:w-3/5">
      
      <div class="flex flex-col gap-12">
        <h1 class="title_base lg:text-3xl text-white whitespace-nowrap">Choisissez vos options</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-6">
          <OptionItem
            v-for="(option, index) in filteredOptions"
            :key="index"
            :option="option"
            :index="index"
          />
        </div>
      </div>

      <div class="flex flex-col gap-12">
        <h1 class="title_base lg:text-3xl text-white whitespace-nowrap">Choisissez vos packs</h1>
        <div class="grid grid-cols-1 gap-y-16 gap-x-6">
          <PackItem
            v-for="(pack, index) in filteredPacks"
            :key="index"
            :pack="pack"
            :index="index"
          />
        </div>
      </div>
      
    </div>

    <div class="lg:fixed lg:right-20 lg:top-12 flex flex-col gap-8 w-full md:w-2/3 lg:w-1/3">

      <DetailCommande :eventDetails="eventDetails" />

      <div class="bg-white rounded-md text-center p-4 flex flex-col gap-4">
        <h3 class="title_base text-black text-xl mb-4">Contactez-nous</h3>
        <p>Appelez-nous au 07.84.86.71.81 ou envoyez-nous un email à contact@soboothparis.com</p>
      </div>

      <button @click="$emit('goToNext')" class="button_base">Continuer ></button>
    </div>

  </section>
</template>

<script setup>
import { computed } from 'vue';
import OptionItem from './options/OptionItem.vue';
import { optionsData } from './options/optionData';
import PackItem from './packs/PackItem.vue';
import { packsData } from './packs/packData';
import DetailCommande from './commande/DetailCommande.vue';
import { useCartStore } from '@/devis/particulier/stores/cart';
import { storeToRefs } from 'pinia';

const cartStore = useCartStore();
const { getCurrentBorne } = storeToRefs(cartStore);

const currentBorne = getCurrentBorne.value;

const props = defineProps({
  eventDetails: {
    type: Object,
    required: true,
  }
});

// Filtered options and packs
const filteredOptions = computed(() => {
  const options = optionsData.filter(option => option.bornes.includes(currentBorne.name));
  return options.sort((a, b) => (a.order[currentBorne.name] || 999) - (b.order[currentBorne.name] || 999));
});

const filteredPacks = computed(() => packsData.filter(pack => pack.bornes.includes(currentBorne.name)));
</script>
