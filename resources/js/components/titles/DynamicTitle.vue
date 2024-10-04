<template>
    <h1 class="text-center font-sf-pro-display text-color-blue-sky text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold">
      {{ title }}
    </h1>
</template>
  
<script setup>
  defineProps({
    title: {
      type: String,
      required: true
    }
  });
</script>