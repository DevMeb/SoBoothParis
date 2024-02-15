<script setup>
  import { Disclosure, DisclosureButton, DisclosurePanel, Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue'
  import { Bars3Icon, XMarkIcon } from '@heroicons/vue/24/outline'
  
    const navigation = [
        { name: 'Tarifs', href: '/tarifs', routeName: 'tarif' },
        { name: 'Localité', href: '/localité', routeName: 'localité' },
        { name: 'Blog', href: '/blog', routeName: 'blog' }
    ]

    const props = defineProps(['currentRoute'])

    import Dropdown from '@/Dropdown.vue'
    import DropdownMobile from '@/DropdownMobile.vue'

    const itemsLocations = [
        'Location Photobooth',
        'Location Photobooth Particulier',
        'Location Photobooth Entreprises',
        'Location Photobooth Mariage',
        'Location Photobooth Anniversaire',
    ]

    const iconsLocations = [
        'MapIcon',
        'HomeIcon',
        'BriefcaseIcon',
        'HeartIcon',
        'CakeIcon',
    ]

    const itemsBornes = [
        'Photobooth',
        'Miroir Magique',
        '360 Vidéo booth',
    ]

    const iconsBornes = [
        'CameraIcon',
        'LightBulbIcon',
        'ArrowPathRoundedSquareIcon',
    ]
</script>

<template>
    <Disclosure as="nav" class="bg-gray-800" v-slot="{ open }">
      <div class="mx-auto w-full px-2 sm:px-6 lg:px-8">
        <div class="relative flex h-16 items-center justify-between">
          <div class="absolute inset-y-0 left-0 flex items-center sm:hidden">
            <!-- Mobile menu button-->
            <DisclosureButton class="relative inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-gray-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
              <span class="absolute -inset-0.5" />
              <span class="sr-only">Open main menu</span>
              <Bars3Icon v-if="!open" class="block h-6 w-6" aria-hidden="true" />
              <XMarkIcon v-else class="block h-6 w-6" aria-hidden="true" />
            </DisclosureButton>
          </div>
          <div class="flex flex-1 items-center justify-center sm:justify-between"> <!-- Remove because logo too big sm:items-stretch -->
            <div class="flex flex-shrink-0 items-center">
              <img class="h-16 w-auto logo" src="/public/images/logo_white_icon.png" alt="Your Company" />
            </div>
            <div class="hidden sm:ml-6 sm:block">
              <div class="flex space-x-4">

                <Dropdown name="Locations" :items="itemsLocations" :icons="iconsLocations" width="w-72" />
                <Dropdown name="Nos Bornes" :items="itemsBornes" :icons="iconsBornes" width="w-48" />

                <a v-for="item in navigation" 
                    :key="item.name" 
                    :href="item.href" 
                    :class="[
                        currentRoute === item.routeName ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white',
                        'rounded-md px-3 py-2 text-sm font-medium'
                    ]" 
                    :aria-current="currentRoute === item.routeName ? 'page' : undefined"
                >
                    {{ item.name }}
                </a>

                <button type="button" class="rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Réservation</button>

              </div>
            </div>
          </div>
        </div>
      </div>
  
      <DisclosurePanel class="sm:hidden">
        <div class="space-y-1 px-2 pb-3 pt-2">
          <DropdownMobile name="Locations" :items="itemsLocations" :icons="iconsLocations" />
          <DropdownMobile name="Nos Bornes" :items="itemsBornes" :icons="iconsBornes" />
          <DisclosureButton 
            v-for="item in navigation" 
            :key="item.name" as="a" 
            :href="item.href" 
            :class="[
                currentRoute === item.routeName ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white',
                'block rounded-md px-3 py-2 text-base font-medium'
            ]" 
            :aria-current="currentRoute === item.routeName ? 'page' : undefined"
          >
             {{ item.name }}
          </DisclosureButton>
          <DisclosureButton 
            class="block rounded-md px-3 py-2 text-base font-medium" 
          >
            <button type="button" class="rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Réservation</button>
          </DisclosureButton>
        </div>
      </DisclosurePanel>
    </Disclosure>
  </template>
