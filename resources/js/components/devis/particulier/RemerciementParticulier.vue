<template>
    <section class="flex flex-col items-center justify-center w-full bg-color-dark min-h-screen w-full bg-color-dark px-sm py-sm gap-y-sm md:px-md md:py-4 md:gap-y-base lg:px-lg lg:gap-y-pc">

        <picture>
            <source media="(min-width: 820px)" :srcset="asset('images/logos/white/pc/big_pc.png')">
            <img :src="asset('images/logos/white/mobile/big.png')" alt="Logo Sobooth" class="rounded-xl h-auto w-full md:w-60 lg:w-80 object-cover" />
        </picture>
        
        
        <h1 class="title_base whitespace-nowrap md:-mt-20 lg:-mt-32">
            Merci pour votre confiance !
        </h1>
    
        <p class="p_white text-center">
            Notre équipe vous contactera rapidement afin d’établir votre devis !
        </p>

        <div class="flex flex-col lg:flex-row items-center justify-center gap-8">
            <DetailCommande :disableAddOrRemoveItems="true" />

            <div class="flex flex-col items-center justify-start gap-12 bg-white rounded-lg border-solid border-4 border-color-blue-sky py-8 px-12">
                <h3 class="title_base text-2xl">Votre contact</h3>

                <div class="flex flex-col items-start justify-center text-black gap-3">
                    <p><span class="underline font-bold pr-2">Nom Prénom :</span> {{ formData.information.firstName }} {{ formData.information.lastName }}</p>
                    <p><span class="underline font-bold pr-2">Email :</span> {{ formData.eventDetails.email }}</p>
                    <p><span class="underline font-bold pr-2">N° Téléphone :</span> {{ formData.information.phone }}</p>
                    <p><span class="underline font-bold pr-2">Informations complémentaires :</span> <br>{{ formData.decouverte.specialRequest }}</p>

                </div>
            </div>
        </div>
        
    </section>    
</template>

<script setup>
import DetailCommande from './commande/DetailCommande.vue';
import { useFormDataParticulier } from '@/devis/particulier/stores/formData'
import { storeToRefs } from 'pinia';

const formDataStore = useFormDataParticulier()
const {
    formData
} = storeToRefs(formDataStore)

const asset = (path) => {
    const baseUrl = window.location.origin;
    return `${baseUrl}/${path}`;
};
</script>