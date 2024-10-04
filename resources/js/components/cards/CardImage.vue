<template>
  <div class="flex flex-col gap-y-6">
    <img :src="src" :alt="alt" class="shadow_bottom" />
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