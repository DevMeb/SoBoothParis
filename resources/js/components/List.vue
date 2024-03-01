<script setup>
const props = defineProps(['localités']);
</script>

<template>
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 custom-cols mx-auto align-center justify-center">
        <div v-for="localité in localités" :key="localité.id" class="mx-auto w-35 m-8 relative flex items-center space-x-3 rounded-lg border border-gray-300 bg-white px-6 py-5 shadow-sm focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 hover:border-gray-400">
          <div class="min-w-0 flex-1">
            <a href="#" class="focus:outline-none">
              <span class="absolute inset-0" aria-hidden="true" />
              <p class="text-sm font-medium text-gray-900">{{ localité.name }}</p>
            </a>
          </div>
        </div>
    </div>      
</template>

<style>
.custom-cols {
    grid-template-columns: repeat(4, 200px);
}
</style>
 