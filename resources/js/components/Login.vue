<script setup>

const props = defineProps(['routeLogin'])
</script>

<template>
    <div class="flex min-h-full flex-1 flex-col justify-center px-6 pb-12 lg:px-8">

      <slot name="alert"></slot>

      <div class="sm:mx-auto sm:w-full sm:max-w-sm">
        <img class="mx-auto h-56 w-auto" src="/public/images/logos/black/pc/big.png" alt="Your Company" />
        <h2 class="mt-10 text-center text-2xl font-bold leading-9 tracking-tight text-gray-900">Connectez-vous à votre compte</h2>
      </div>
  
      <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
        <slot name="errors"></slot>
        <slot name="login"></slot>
      </div>
    </div>
  </template>
  