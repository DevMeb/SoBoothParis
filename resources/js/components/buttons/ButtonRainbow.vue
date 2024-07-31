<template>
    <button class="relative bg-gradient-to-r from-color-start-button to-color-end-button text-white text-xl md:text-2xl font-bold py-4 px-8 lg:py-6 lg:px-12 rounded-md shadow-[-12px_7px_25px_1px_#9C23DD,0px_16px_16px_0px_#00C2FF]">
        {{ text }}
        <img :src="src" alt="Icon" class="absolute w-auto h-full -top-[130%] sm:-left-1/3 sm:-top-1/2 scale-300 md:scale-400 lg:scale-400">
    </button>
</template>

<script setup>
  defineProps({
    text: {
      type: String,
      required: true
    },
    src: {
      type: String,
      required: true
    },
  });
</script>