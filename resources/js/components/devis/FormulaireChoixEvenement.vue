<template>
    <section class="flex flex-col items-center justify-center bg-color-dark w-full px-12 py-24 lg:p-48 gap-y-8">
        <h1 class="title_base text-white font-bold text-center">
            Veuillez choisir votre type d'évènement
        </h1>

        <div class="flex flex-col space-y-4 w-full md:w-1/2">
            <!-- Particulier: Anniversaire -->
            <div 
                @click="$emit('choixEvenement', 'Particulier')" 
                class="p_white text-xl md:text-2xl lg:text-3xl bg-color-blue-sky text-center py-4 shadow hover:bg-gray-200 hover:text-color-dark cursor-pointer rounded-3xl">
                Anniversaire
            </div>

            <!-- Particulier: Mariage -->
            <div 
                @click="$emit('choixEvenement', 'Particulier')" 
                class="p_white text-xl md:text-2xl lg:text-3xl bg-color-blue-sky text-center py-4 shadow hover:bg-gray-200 hover:text-color-dark cursor-pointer rounded-3xl">
                Mariage
            </div>

            <!-- Professionnel: Professionel -->
            <div 
                @click="$emit('choixEvenement', 'Professionel')" 
                class="p_white text-xl md:text-2xl lg:text-3xl bg-color-blue-sky text-center py-4 shadow hover:bg-gray-200 hover:text-color-dark cursor-pointer rounded-3xl">
                Professionel
            </div>

            <!-- Particulier: Autre -->
            <div 
                @click="$emit('choixEvenement', 'Particulier')" 
                class="p_white text-xl md:text-2xl lg:text-3xl bg-color-blue-sky text-center py-4 shadow hover:bg-gray-200 hover:text-color-dark cursor-pointer rounded-3xl">
                Autre
            </div>
        </div>
    </section>
</template>
  
<script setup>
import { defineEmits } from 'vue';

const emit = defineEmits(['choixEvenement']);
</script>
  