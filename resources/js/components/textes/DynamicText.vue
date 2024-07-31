<template>
  <p
    :class="{ 
      'text-white': textWhite,
      'text-center': center,
      'text-justify': !center,
    }" 
    class="font-coolvetica font-semibold text-center text-sm sm:text-base md:text-lg lg:text-xl text-color-black leading-relaxed">
    {{ text }}
  </p>
</template>

<script setup>
  defineProps({
    text: {
      type: String,
      required: true
    }, 
    textWhite: {
      type: Boolean,
      required: false,
      default: false
    },
    center: {
      type: Boolean,
      required: false,
      default: true
    }
  });
</script>
