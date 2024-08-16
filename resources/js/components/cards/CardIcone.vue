<template>
  <div class="flex flex-col items-center gap-y-10">
    <div class="flex flex-col items-center gap-y-2.5">
        <img :src="src" :alt="alt"/>
        <h3 class="title_savoir_faire">{{ title }}</h3>
    </div>
    
    <p class="p_savoir_faire">
      {{ text }}
    </p>
  </div>
</template>

<script setup>
 defineProps({
  src: {
      type: String,
      required: true
  },
  title: {
      type: String,
      required: true
  },
  text: {
    type: String,
    required: true
  },
  alt: {
    type: String,
    required: true
  },
});
</script>