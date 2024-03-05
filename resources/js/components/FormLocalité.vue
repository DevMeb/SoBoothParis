<script setup>
import { ref, toRefs } from 'vue'

const props = defineProps(['name', 'images', 'imageSelected'])

const { name, imageSelected } = toRefs(props)

const existingImage = ref(false)
//Si la localité possède une image alors on affiche le select image
if (imageSelected !== null) {
  existingImage.value = true
}
</script>

<template>
      <div class="space-y-12">
        <div class="border-b border-gray-900/10 pb-12">
          <p class="mt-1 text-sm leading-6 text-gray-600">Ces informations vont être visible pour la partie localité.</p>
  
          <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
            <div class="sm:col-span-4">
              <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Nom</label>
              <div class="mt-2">
                <div class="flex rounded-md shadow-sm ring-1 ring-inset ring-gray-300 focus-within:ring-2 focus-within:ring-inset focus-within:ring-indigo-600 sm:max-w-md">
                  <input v-model="name" type="text" name="name" id="name" autocomplete="name" class="block flex-1 border-0 bg-transparent py-1.5 pl-1 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6" />
                </div>
              </div>
            </div>

            
            
            <div class="sm:col-span-4" v-if="!existingImage">
              <label for="image" class="block text-sm font-medium leading-6 text-gray-900">Ajouter une nouvelle bannière</label>
              <div class="mt-2">
                <div class="flex rounded-md shadow-sm ring-1 ring-inset ring-gray-300 focus-within:ring-2 focus-within:ring-inset focus-within:ring-indigo-600 sm:max-w-md">
                  <input type="file" name="image" id="image" autocomplete="name" class="block flex-1 border-0 bg-transparent py-1.5 pl-1 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6" />
                </div>
              </div>

              <fieldset>
                <legend class="sr-only">Image choices</legend>
                <div class="space-y-5 mt-8">
                  <div class="relative flex items-start">
                    <div class="flex h-6 items-center">
                      <input v-model="existingImage" id="existingImage" aria-describedby="existing-image" name="existing-image" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                    </div>
                    <div class="ml-3 text-sm leading-6">
                      <label for="comments" class="font-medium text-gray-900">Choisir une bannière existante</label>
                    </div>
                  </div>
                </div>
              </fieldset>
            </div>

            <div v-else class="sm:col-span-4">
              <select-image :images="images" :image-selected="imageSelected" @new-image="existingImage = false"></select-image>
            </div>

          </div>
        </div>
      </div>
  
      <div class="mt-6 flex items-center justify-end gap-x-6">
        <a href="/admin/localité" type="button" class="text-sm font-semibold leading-6 text-gray-900">Annuler</a>
        <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Sauvegarder</button>
      </div>
</template>
