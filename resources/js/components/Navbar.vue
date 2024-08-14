<script setup>
  import { Disclosure, DisclosureButton, DisclosurePanel, Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue'
  import { Bars3Icon, XMarkIcon } from '@heroicons/vue/24/outline'
  
  const props = defineProps(['currentRoute', 'user'])

  const navigation = [
      { name: 'Tarifs', href: '/tarifs', routeName: 'tarif' },
      { name: 'Localité', href: '/localité', routeName: 'localité' },
      { name: 'Blog', href: '/blog', routeName: 'blog' }
  ]

  const navigationAdmin = [
      { name: 'Articles', href: '/admin/article', routeName: 'admin.article' },
      { name: 'Localité', href: '/admin/localité', routeName: 'admin.localité' },
  ]

  import Dropdown from '@/Dropdown.vue'
  import DropdownMobile from '@/DropdownMobile.vue'

  const itemsLocations = [
    { name: 'Location Photobooth', href: '/', routeName: 'location' },
    { name: 'Location Photobooth', href: '/', routeName: 'location' },
    { name: 'Location Photobooth', href: '/', routeName: 'location' },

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
    <Disclosure as="nav" class="bg-gradient-to-r from-color-start to-color-end" v-slot="{ open }">
      <div class="mx-auto w-full px-2 sm:px-6 lg:px-8">

        <div class="relative flex h-24 items-center justify-between">

          <!--
          <div class="absolute inset-y-0 right-0 flex items-center sm:hidden">
            <DisclosureButton class="relative inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-gray-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
              <span class="absolute -inset-0.5" />
              <span class="sr-only">Open main menu</span>
              <Bars3Icon v-if="!open" class="block h-6 w-6" aria-hidden="true" />
              <XMarkIcon v-else class="block h-6 w-6" aria-hidden="true" />
            </DisclosureButton>
          </div>
        -->

          <div class="flex flex-1 items-center justify-between"> <!-- Remove because logo too big sm:items-stretch -->
            <div class="flex flex-shrink-0 items-center gap-x-8">
              <img class="" src="/public/images/logos/white/mobile/big.png" alt="Icone SoBoothParis" />
              <button class="font-coolvetica rounded-md text-white bg-color-blue-sky px-2.5 py-1 text-xl shadow-bottom">Faire un devis</button>
            </div>
            
            <div class="hidden sm:ml-6 sm:block">
              <div class="flex space-x-2 items-center">

                <template v-if="!user">
                  <Dropdown name="Locations" :items="itemsLocations" :icons="iconsLocations" width="w-72" />
                  <Dropdown name="Nos Bornes" :items="itemsBornes" :icons="iconsBornes" width="w-48" />
  
                  <a v-for="item in navigation" 
                      :key="item.name" 
                      :href="item.href" 
                      :class="[
                        currentRoute.substring(0, currentRoute.lastIndexOf('.')) === item.routeName ? 'bg-color-button' : '',
                          'rounded-md px-3 py-2 text-base font-medium text-white hover:bg-black/30'
                      ]" 
                      :aria-current="currentRoute === item.routeName ? 'page' : undefined"
                  >
                      {{ item.name }}
                  </a>
  
                  <!-- Ajoute une classe supplémentaire spécifique à ce bouton -->
                  <button type="button" class="specific-margin rounded-full bg-color-button px-4 py-2 text-base font-semibold text-white shadow-sm">Faire un devis</button>
  
                </template>
                <template v-else>
                  <a v-for="item in navigationAdmin" 
                      :key="item.name" 
                      :href="item.href" 
                      :class="[
                          currentRoute.substring(0, currentRoute.lastIndexOf('.')) === item.routeName ? 'bg-color-button' : '',
                          'rounded-md px-3 py-2 text-base font-medium text-white hover:bg-black/30'
                      ]" 
                      :aria-current="currentRoute === item.routeName ? 'page' : undefined"
                  >
                      {{ item.name }}
                  </a>
                  <slot name="logout"></slot>
                </template>
              </div>
            </div>

            <DisclosureButton class="inline-flex items-center justify-center rounded-md p-2 text-white focus:bg-color-blue-sky focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
              <span class="absolute -inset-0.5" />
              <span class="sr-only">Open main menu</span>
              <Bars3Icon v-if="!open" class="block h-6 w-6" aria-hidden="true" />
              <XMarkIcon v-else class="block h-6 w-6" aria-hidden="true" />
            </DisclosureButton>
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
                currentRoute === item.routeName ? 'bg-gray-900 text-white' : 'text-white hover:bg-gray-700 hover:text-white',
                'block rounded-md px-3 py-2 text-base font-medium'
            ]" 
            :aria-current="currentRoute === item.routeName ? 'page' : undefined"
          >
             {{ item.name }}
          </DisclosureButton>
          <DisclosureButton 
            class="block rounded-md px-3 py-2 text-base font-medium" 
          >
          </DisclosureButton>
        </div>
      </DisclosurePanel>
    </Disclosure>
  </template>
