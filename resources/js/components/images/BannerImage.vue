<template>
      <img
        class="mt-6 max-w-full h-auto"
        :src="src"
        :srcset="srcSet"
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
    },
    srcSet: {
      type: String,
      required: false
    },
  });
</script>