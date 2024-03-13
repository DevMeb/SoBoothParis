<script setup>
const props = defineProps(['localités']);
</script>

<!-- 

<template>
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 custom-cols mx-auto align-center justify-center">
        <div v-for="localité in localités" :key="localité.id" class="mx-auto w-60 m-8 relative flex items-center space-x-3 rounded-lg border border-gray-300 bg-white px-6 py-5 shadow-sm focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 hover:border-gray-400">
          <div class="min-w-0 flex-1">
            <a :href="`localité/` + localité.id" class="focus:outline-none">
              <span class="absolute inset-0" aria-hidden="true" />
              <p class="text-sm font-medium text-gray-900">{{ localité.name }}</p>
            </a>
          </div>
        </div>
    </div>      
</template>
-->

<template>
  <div class="mx-auto max-w-7xl px-6 lg:px-8">
    <ul role="list" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <li v-for="localité in localités" :key="localité.id" class="col-span-1 divide-y divide-gray-200 rounded-lg bg-white shadow">
        <a :href="`localité/${localité.slug}-${localité.id}`" class="focus:outline-none">
          <div class="flex w-full items-center justify-between space-x-6 p-6">
            <div class="flex-1 truncate">
              <div class="flex items-center space-x-3">
                <h3 class="truncate text-sm font-medium text-gray-900">{{ localité.name }}</h3>
              </div>
            </div>
          </div>
        </a>
      </li>
    </ul>
  </div>
</template>



<style>
.custom-cols {
    grid-template-columns: repeat(4, 250px);
}
</style>
 