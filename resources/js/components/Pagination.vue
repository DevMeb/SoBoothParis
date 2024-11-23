<template>
    <nav v-if="pagination && pagination.links" class="flex items-center justify-between border-t border-gray-200 px-4 sm:px-0 mt-4">
      <!-- Lien vers la page précédente -->
      <div class="-mt-px flex w-0 flex-1">
        <a
          v-if="pagination.prev_page_url"
          :href="pagination.prev_page_url"
          class="inline-flex items-center border-t-2 border-transparent pr-1 pt-4 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700"
        >
          <ArrowLongLeftIcon class="mr-3 size-5 text-gray-400" aria-hidden="true" />
          Précédent
        </a>
      </div>
    
      <!-- Lien vers les pages -->
      <div class="hidden md:-mt-px md:flex">
        <a
          v-for="(link, index) in pageLinks"
          :key="index"
          :href="link.url || '#'"
          :class="[ 
            'inline-flex items-center border-t-2 px-4 pt-4 text-sm font-medium',
            link.active ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'
          ]"
        >{{ link.label }}</a>
      </div>
    
      <!-- Lien vers la page suivante -->
      <div class="-mt-px flex w-0 flex-1 justify-end">
        <a
          v-if="pagination.next_page_url"
          :href="pagination.next_page_url"
          class="inline-flex items-center border-t-2 border-transparent pl-1 pt-4 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700"
        >
          Suivant
          <ArrowLongRightIcon class="ml-3 size-5 text-gray-400" aria-hidden="true" />
        </a>
      </div>
    </nav>
    <!-- Message si aucune pagination n'est disponible -->
  </template>
    
  <script setup>
  import { ArrowLongLeftIcon, ArrowLongRightIcon } from '@heroicons/vue/20/solid'
  import { computed } from 'vue';
  
  // Définir les props pour recevoir la pagination
  const props = defineProps({
    pagination: {
      type: Object,
      required: true,
    },
  })
  
  // Filtrer les liens pour exclure le premier et le dernier
  const pageLinks = computed(() => props.pagination.links.slice(1, -1))
  </script>
  