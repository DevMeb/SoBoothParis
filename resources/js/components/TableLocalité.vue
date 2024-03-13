<script setup>
const props = defineProps([
    'localités',
    'createRoute',
    'editRoute',
    'destroyRoute',
])

import { ref } from 'vue'

const showConfirmationDialog = ref(false)

let formToSubmit = null
const confirmDelete = (button) => {
    showConfirmationDialog.value = true
    formToSubmit = button.target.form
}

</script>

<template>

    <confirmation-dialog 
    :open="showConfirmationDialog"
    title="Suppression d'un article"
    message="Etes-vous sûr de vouloir supprimer la localité, cette action est irréversible ?"
    @close-dialog="showConfirmationDialog = false"
    @delete-item="showConfirmationDialog = false, formToSubmit && formToSubmit.submit()"
    ></confirmation-dialog>
    
    <div class="px-4 sm:px-6 lg:px-8">
      <slot name="alert"></slot>
      <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
          <h1 class="text-base font-semibold leading-6 text-gray-900">Les localités</h1>
          <p class="mt-2 text-sm text-gray-700">La liste de toutes vos localités avec leur nom et image bannière.</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
          <a
          :href="createRoute"
          class="block rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
          Ajouter localité
        </a>
        </div>
      </div>
      <div class="mt-8 flow-root">
        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
          <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
            <table class="min-w-full divide-y divide-gray-300">
              <thead>
                <tr>
                  <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Nom</th>
                  <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-0">Image Bannière</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200">
                <tr v-if="localités.data.length" v-for="localité in localités.data" :key="localité.id">
                  <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-0">{{ localité.name }}</td>
                  <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                    
                    <img class="h-16 w-auto" :src="localité.imageUrl" alt="Image bannière" />
                  </td>
                  <td class="whitespace-nowrap px-3 py-4 text-right text-sm text-gray-500 font-medium sm:pr-0 flex justify-end items-center gap-1">
                    <a :href="editRoute.replace('__id__', localité.id)" class="text-indigo-600 hover:text-indigo-900">Modifier
                      <span class="sr-only"></span>
                    </a> 
                    |
                    <slot name="destroy" :localité-id="localité.id" :confirm-delete="confirmDelete"></slot>
                  </td>
                </tr>
                <p v-else class="mt-2 text-sm text-gray-700">Aucune données crée !</p>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
</template>
  
