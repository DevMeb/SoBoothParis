<template>
    <button type="button" 
            :class="{
              'px-4 py-2 text-base': !big,
              'px-8 py-4 text-lg': big,
              'shadow-bottom': shadow,
            }"
            class="mt-12 rounded-full bg-color-blue-sky  font-bold text-white">
        {{ text }}
    </button>
</template>

<script setup>
  defineProps({
    text: {
      type: String,
      required: true
    },
    big: {
      type: Boolean,
      required: false,
      default: false
    },
    shadow: {
      type: Boolean,
      required: false,
      default: true
    }
  });
</script>