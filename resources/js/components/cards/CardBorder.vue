<template>
    <div class="flex justify-center container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-center justify-center lg:w-full xl:w-8/12 h-auto bg-color-dark text-white gap-y-4 py-12 px-2 sm:px-8 border-8 border-color-blue-sky font-bold rounded-50">
            <div class="flex flex-col flex-col-reverse md:flex-row items-center justify-center gap-4">
                <p class="text-sm sm:text-xl md:text-2xl lg:text-3xl font-sf-pro-display">{{ title }}</p>
                <img v-if="icone"
                    :src="src" 
                    :alt="alt" 
                    class="w-auto h-12 scale-200 sm:scale-250"
                >
            </div>
            <button-mid :text="textButton" :big="true" :shadow="false"></button-mid>
        </div>
    </div>
</template>
<script setup>
 import ButtonMid from '@/buttons/ButtonMid.vue';

 defineProps({
  src: {
      type: String,
      required: false
  },
  alt: {
    type: String,
    required: false
  },
  title: {
      type: String,
      required: true
  },
  icone: {
    type: Boolean,
    required: false,
    default: false
  },
  textButton: {
    type: String,
    required: false,
    default: 'Je fais ma demande'
  }
});
</script>