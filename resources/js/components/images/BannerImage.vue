<template>
      <img
        class="m-auto mt-12 rounded-30 max-w-full h-auto"
        :src="src"
        :alt="alt"
      />
</template>
  
<script setup>
  defineProps({
    src: {
      type: String,
      required: true
    },
    alt: {
      type: String,
      default: 'Image bannière'
    }
  });
</script>