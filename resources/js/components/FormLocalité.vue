<script setup>
import { ref, computed } from 'vue'

const { localité, images } = defineProps(['localité', 'images'])

//const name = ref(localité.name)
//const imagePath = ref(localité.image)

const currentInputType = ref(localité.image ? 'select' : 'upload');

const toggleInputType = (type) => {
  currentInputType.value = type
}
const selectedImage = computed(() => images.find(image => image.path === localité.image) || null)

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
                  <input v-model="localité.name" type="text" name="name" id="name" autocomplete="name" class="block flex-1 border-0 bg-transparent py-1.5 pl-1 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6" />
                </div>
              </div>
            </div>
            
            <div class="sm:col-span-4" v-if="currentInputType === 'upload'">
              <label for="image" class="block text-sm font-medium leading-6 text-gray-900">Ajouter une nouvelle bannière</label>
              <div class="mt-2">
                <div class="flex rounded-md shadow-sm ring-1 ring-inset ring-gray-300 focus-within:ring-2 focus-within:ring-inset focus-within:ring-indigo-600 sm:max-w-md">
                  <input type="file" name="image" id="image" autocomplete="name" class="block flex-1 border-0 bg-transparent py-1.5 pl-1 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6" />
                </div>
              </div>

              <fieldset>
                <legend class="sr-only">Choix Images</legend>
                <div class="space-y-5 mt-8">
                  <div class="relative flex items-start">
                    <div class="flex h-6 items-center">
                      <input v-model="showUploadInput" @click="toggleInputType('select')" id="uploadCheckbox" aria-describedby="uploadCheckboxe" name="uploadCheckbox" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                    </div>
                    <div class="ml-3 text-sm leading-6">
                      <label for="comments" class="font-medium text-gray-900">Choisir une bannière existante</label>
                    </div>
                  </div>
                </div>
              </fieldset>
            </div>

            <div v-if="currentInputType === 'select'" class="sm:col-span-4">
              <select-image :images="images" :selected-image="selectedImage"></select-image>

              <fieldset>
                <legend class="sr-only">Choix Image</legend>
                <div class="space-y-5 mt-8">
                  <div class="relative flex items-start">
                    <div class="flex h-6 items-center">
                      <input @click="toggleInputType('upload')" id="selectCheckbox" aria-describedby="selectCheckbox" name="selectCheckbox" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600" />
                    </div>
                    <div class="ml-3 text-sm leading-6">
                      <label for="comments" class="font-medium text-gray-900">Ajouter une nouvelle bannière</label>
                    </div>
                  </div>
                </div>
            </fieldset>
            </div>

            <div class="sm:col-span-4">
              <label for="title1" class="block text-sm font-medium leading-6 text-gray-900">Titre 1</label>
              <div class="mt-2">
                <div class="flex rounded-md shadow-sm ring-1 ring-inset ring-gray-300 focus-within:ring-2 focus-within:ring-inset focus-within:ring-indigo-600 sm:max-w-md">
                  <input v-model="localité.title1" type="text" name="title1" id="title1" autocomplete="title1" class="block flex-1 border-0 bg-transparent py-1.5 pl-1 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6" />
                </div>
              </div>
            </div>

            <div class="sm:col-span-4">
              <label for="title2" class="block text-sm font-medium leading-6 text-gray-900">Titre 2</label>
              <div class="mt-2">
                <div class="flex rounded-md shadow-sm ring-1 ring-inset ring-gray-300 focus-within:ring-2 focus-within:ring-inset focus-within:ring-indigo-600 sm:max-w-md">
                  <input v-model="localité.title2" type="text" name="title2" id="title2" autocomplete="title2" class="block flex-1 border-0 bg-transparent py-1.5 pl-1 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6" />
                </div>
              </div>
            </div>

            <div class="sm:col-span-4">
              <label for="text1" class="block text-sm font-medium leading-6 text-gray-900">Texte 1</label>
              <div class="mt-2">
                <textarea v-model="localité.text1" rows="4" name="text1" id="text1" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
              </div>
            </div>

            <div class="sm:col-span-4">
              <label for="text2" class="block text-sm font-medium leading-6 text-gray-900">Texte 2</label>
              <div class="mt-2">
                <textarea v-model="localité.text2" rows="4" name="text2" id="text2" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
              </div>
            </div>

            <div class="sm:col-span-4">
              <label for="text3" class="block text-sm font-medium leading-6 text-gray-900">Texte 3</label>
              <div class="mt-2">
                <textarea v-model="localité.text3" rows="4" name="text3" id="text3" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
              </div>
            </div>

            <div class="sm:col-span-4">
              <label for="text4" class="block text-sm font-medium leading-6 text-gray-900">Texte 4</label>
              <div class="mt-2">
                <textarea v-model="localité.text4" rows="4" name="text4" id="text4" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
              </div>
            </div>

            <div class="sm:col-span-4">
              <label for="title3" class="block text-sm font-medium leading-6 text-gray-900">Titre 3</label>
              <div class="mt-2">
                <div class="flex rounded-md shadow-sm ring-1 ring-inset ring-gray-300 focus-within:ring-2 focus-within:ring-inset focus-within:ring-indigo-600 sm:max-w-md">
                  <input v-model="localité.title3" type="text" name="title3" id="title3" autocomplete="title3" class="block flex-1 border-0 bg-transparent py-1.5 pl-1 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6" />
                </div>
              </div>
            </div>

            <div class="sm:col-span-4">
              <label for="title4" class="block text-sm font-medium leading-6 text-gray-900">Titre 4</label>
              <div class="mt-2">
                <div class="flex rounded-md shadow-sm ring-1 ring-inset ring-gray-300 focus-within:ring-2 focus-within:ring-inset focus-within:ring-indigo-600 sm:max-w-md">
                  <input v-model="localité.title4" type="text" name="title4" id="title4" autocomplete="title4" class="block flex-1 border-0 bg-transparent py-1.5 pl-1 text-gray-900 placeholder:text-gray-400 focus:ring-0 sm:text-sm sm:leading-6" />
                </div>
              </div>
            </div>

            <div class="sm:col-span-4">
              <label for="text5" class="block text-sm font-medium leading-6 text-gray-900">Text 5</label>
              <div class="mt-2">
                <textarea v-model="localité.text5" rows="4" name="text5" id="text5" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
              </div>
            </div>

          </div>
        </div>
      </div>
  
      <div class="mt-6 flex items-center justify-end gap-x-6">
        <a href="/admin/localité" type="button" class="text-sm font-semibold leading-6 text-gray-900">Annuler</a>
        <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Sauvegarder</button>
      </div>
</template>
