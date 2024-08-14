<template>
  <div class="card_image_button">
    <img :src="src" :alt="alt" />
    <div class="div_card_button">
        <button class="card_button">
            Voir la borne >
        </button>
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