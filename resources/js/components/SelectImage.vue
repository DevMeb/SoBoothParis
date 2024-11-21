<script setup>
import { Listbox, ListboxButton, ListboxLabel, ListboxOption, ListboxOptions } from '@headlessui/vue'
import { CheckIcon, ChevronUpDownIcon } from '@heroicons/vue/20/solid'
import { ref } from 'vue'

// Propriétés
const { selectedImage, images } = defineProps(['selectedImage', 'images'])

// Initialisation de la sélection à partir des props
const selectedImageRef = ref(
  images.find((image) => image.path === selectedImage) || null
)
</script>

<template>
    <Listbox as="div" v-model="selectedImageRef">
        <ListboxLabel class="block text-sm font-medium leading-6 text-gray-900">Choisir une image bannière existante</ListboxLabel>
        <div class="relative mt-2">
            <ListboxButton class="relative w-full cursor-default rounded-md bg-white py-1.5 pl-3 pr-10 text-left text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:text-sm sm:leading-6">
                <span class="flex items-center" v-if="selectedImageRef">
                    <img :src="selectedImageRef.pathUrl" alt="" class="h-16 w-auto flex-shrink-0 rounded-full" />
                    <span class="ml-3 block truncate">{{ selectedImageRef.name }}</span>
                    <input type="hidden" name="imagePath" :value="selectedImageRef.path" />
                </span>
                <span v-else>
                    <span class="ml-3 block truncate">Sélectionner une image</span>
                </span>
                <span class="pointer-events-none absolute inset-y-0 right-0 ml-3 flex items-center pr-2">
                    <ChevronUpDownIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
                </span>
            </ListboxButton>

            <transition leave-active-class="transition ease-in duration-100" leave-from-class="opacity-100" leave-to-class="opacity-0">
                <ListboxOptions class="absolute z-10 mt-1 max-h-56 w-full overflow-auto rounded-md bg-white py-1 text-base shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none sm:text-sm">
                    <ListboxOption as="template" v-for="image in images" :key="image.id" :value="image" v-slot="{ active, selected }">
                        <li :class="[active ? 'bg-indigo-600 text-white' : 'text-gray-900', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                            <div class="flex items-center">
                                <img :src="image.pathUrl" alt="" class="h-16 w-auto flex-shrink-0 rounded-full" />
                                <span :class="[selected ? 'font-semibold' : 'font-normal', 'ml-3 block truncate']">{{ image.name }}</span>
                            </div>

                            <span v-if="selected" :class="[active ? 'text-white' : 'text-indigo-600', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                <CheckIcon class="h-5 w-5" aria-hidden="true" />
                            </span>
                        </li>
                    </ListboxOption>
                </ListboxOptions>
            </transition>
        </div>
    </Listbox>
</template>
