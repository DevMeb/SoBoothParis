<template>
    <div class="w-80 flex flex-col items-center">
      <img :src="src" :alt="alt" class="w-full h-auto rounded-xl border-8 border-color-blue-sky" />
      <div class="flex justify-center mt-4 mb-2">
        <button class="bg-gradient-to-r from-color-end to-color-start text-white px-4 py-2 rounded-md font-coolvetica font-bold">Voir la borne ></button>
      </div>
    </div>
</template>
  
<script setup>
  const props = defineProps({
    src: {
      type: String,
      required: true
    },
    alt: {
      type: String,
      required: true
    }
  });
</script>