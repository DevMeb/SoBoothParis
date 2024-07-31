<template>
  <div
      :class="{ 'border-4 border-white rounded-30 p-4': border }" 
      class="flex flex-col justify-evenly gap-4 font-semibold text-white"
    >
    <div class="flex justify-center 2xl:justify-start gap-2 items-center">
      <img 
        :src="src" 
        :alt="alt"
        :class="{ 
          'scale-400': scale,
          'scale-250 lg:scale-300': !scale
        }"
        class="h-12 w-auto"
      >
      <h3 class="font-coolvetica text-lg 2xl:text-xl font-semibold text-white whitespace-nowrap">
        {{ title }}
      </h3>
    </div>
    <p
      :class="{'text-justify': !center, 'text-center lg:text-justify': center}" 
      class="font-catamaran text-sm xl:text-base 2xl:text-base font-semibold text-white"
    >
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
  border: {
    type: Boolean,
    required: false,
    default: false
  },
   scale: {
    type: Boolean,
    required: false,
    default: false
  },
  center: {
    type: Boolean,
    required: false,
    default: false
  },
});
</script>