<script setup>
  import { Disclosure, DisclosureButton, DisclosurePanel, Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue'
  import { Bars3Icon, XMarkIcon } from '@heroicons/vue/24/outline'
  
  const props = defineProps(['currentRoute', 'user'])
  
  const navigation = [
      { name: 'Localité', href: '/localité', routeName: 'localité' },
      { name: 'Blog', href: '/blog', routeName: 'blog' },
      { name: 'FAQ', href: '/faq', routeName: 'faq' }
  ]

  const navigationAdmin = [
      /*{ name: 'Articles', href: '/admin/article', routeName: 'admin.article' },*/
      { name: 'Localité', href: '/admin/localité', routeName: 'admin.localité' },
      { name: 'Devis PRO', href: '/admin/devis-pro', routeName: 'admin.devis-pro' },
      { name: 'Devis PARTICULIER', href: '/admin/devis-particulier', routeName: 'admin.devis-particulier' },
      { name: 'Newsletter', href: '/admin/newsletter', routeName: 'admin.newsletter' },
  ]

  import Dropdown from '@/Dropdown.vue'
  import DropdownMobile from '@/DropdownMobile.vue'

  const itemsLocations = [
    { name: 'Photobooth Mariage', href: '/photobooth-mariage', routeName: 'mariage' },
    { name: 'Photobooth Anniversaire', href: '/photobooth-anniversaire', routeName: 'anniversaire' },
    { name: 'Photobooth Entreprise', href: '/photobooth-entreprise', routeName: 'entreprise' },
  ]

  const iconsLocations = [
      'MapIcon',
      'HomeIcon',
      'BriefcaseIcon',
      'HeartIcon',
      'CakeIcon',
  ]

  const itemsBornes = [
    { name: 'Photobooth', href: '/location-photobooth', routeName: 'photobooth' },
    { name: 'Mirroir Magique', href: '/photobooth-miroir', routeName: 'miroir' },
    { name: '360 Vidéo Booth', href: '/photobooth-360', routeName: '360' },
  ]

  const iconsBornes = [
      'CameraIcon',
      'LightBulbIcon',
      'ArrowPathRoundedSquareIcon',
  ]

  const asset = (path) => {
  const baseUrl = window.location.origin;
  return `${baseUrl}/${path}`;
  };
</script>

<template>
  <Disclosure as="nav" class="bg-gradient-to-r from-color-start to-color-end" v-slot="{ open }">
    <div class="mx-auto w-full px-2 md:px-6 lg:px-8">

      <div class="relative flex h-24 items-center justify-between">

        <div class="absolute inset-y-0 right-0 flex items-center nav-dropdown:hidden">
          <DisclosureButton class="relative inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-gray-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
            <span class="absolute -inset-0.5" />
            <span class="sr-only">Open main menu</span>
            <Bars3Icon v-if="!open" class="block h-6 w-6" aria-hidden="true" />
            <XMarkIcon v-else class="block h-6 w-6" aria-hidden="true" />
          </DisclosureButton>
        </div>

        <div class="flex flex-1 items-center justify-between"> <!-- Remove because logo too big sm:items-stretch -->
          <div class="flex flex-shrink-0 items-center gap-x-0 xs:gap-x-8">
            <a href="/">
              <img class="mb-3" :src="asset('images/logos/white/mobile/big.png')" alt="Icone SoBoothParis" />
            </a>
            <a href="/devis" class="nav-dropdown:hidden sm:ml-32 md:ml-48 button_navbar">Faire un devis</a>
          </div>
          
          <div class="hidden md:ml-6 nav-dropdown:block">
            <div class="flex gap-x-2 items-center">

              <template v-if="!user">
                <Dropdown name="Locations" :items="itemsLocations" :icons="iconsLocations" width="w-72" />
                <Dropdown name="Nos Bornes" :items="itemsBornes" :icons="iconsBornes" width="w-48" />

                <a v-for="item in navigation" 
                    :key="item.name" 
                    :href="item.href" 
                    :class="[
                      currentRoute.substring(0, currentRoute.lastIndexOf('.')) === item.routeName ? 'bg-color-blue-sky' : '',
                        'rounded-md px-3 py-2 text-base font-medium text-white hover:bg-black/30'
                    ]" 
                    :aria-current="currentRoute === item.routeName ? 'page' : undefined"
                >
                    {{ item.name }}
                </a>

                <a href="/devis" class="ml-8 button_navbar">Faire un devis</a>  
              </template>
              <template v-else>
                <a v-for="item in navigationAdmin" 
                    :key="item.name" 
                    :href="item.href" 
                    :class="[
                        currentRoute.substring(0, currentRoute.lastIndexOf('.')) === item.routeName ? 'bg-color-blue-sky' : '',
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

        </div>
        
      </div>

    </div>

    <DisclosurePanel class="nav-dropdown:hidden">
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
