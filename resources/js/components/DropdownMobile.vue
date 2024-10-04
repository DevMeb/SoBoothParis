<script setup>
import { DisclosureButton } from '@headlessui/vue'
import { Menu, MenuButton, MenuItems, MenuItem } from '@headlessui/vue'
import { ChevronDownIcon  } from '@heroicons/vue/24/solid'
import * as HeroiconsSolid from '@heroicons/vue/24/solid'


const props = defineProps(['name', 'items', 'icons', 'width'])
const isCurrent = false;

const iconsMap = HeroiconsSolid

const getIcon = (iconName) => {
    const icon = iconsMap[iconName]
    if (!icon) return null
    return icon
}

</script>

<template>
    <Menu as="div" class="relative inline-block text-left w-full">
      <div>
        <MenuButton
        :class="[
        isCurrent ? 'bg-gray-900 text-white' : 'text-white hover:bg-color-blue-sky hover:text-white',
                'flex items-center justify-between w-full block rounded-md px-3 py-2 text-base font-medium']"
        >
          {{ props.name }}
          <ChevronDownIcon
            class="-mr-1 ml-2 h-5 w-5 text-white hover:text-white"
            aria-hidden="true"
          />
        </MenuButton>
      </div>

      <transition
        enter-active-class="transition duration-100 ease-out"
        enter-from-class="transform scale-95 opacity-0"
        enter-to-class="transform scale-100 opacity-100"
        leave-active-class="transition duration-75 ease-in"
        leave-from-class="transform scale-100 opacity-100"
        leave-to-class="transform scale-95 opacity-0"
      >
        <MenuItems
          class="w-full z-10 absolute mt-2 origin-top-right divide-y divide-gray-100 rounded-md bg-gradient-to-r from-color-end to-color-start shadow-lg ring-1 ring-black/5 focus:outline-none"
        >
          <div class="px-1 py-1">
            <MenuItem v-for="(item, index) in items" :key="index" v-slot="{ active }">
              <a
                :href="item.href"
                :class="[
                  active ? 'bg-gray-700 text-white' : 'text-white',
                  'group flex w-full items-center rounded-md px-2 py-2 text-sm font-semibold',
                ]"
              >
                <template v-if="icons && icons.length > index">
                    <component :is="getIcon(icons[index])" class="mr-2 h-5 w-5 text-white" aria-hidden="true" />
                </template>
                {{ item.name }}
              </a>
            </MenuItem>
          </div>
        </MenuItems>
      </transition>
    </Menu>
</template>