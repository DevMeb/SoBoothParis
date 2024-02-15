<script setup>
  const navigation = {
    locations: [
      { name: 'Particulier', href: '#' },
      { name: 'Entreprise', href: '#' },
      { name: 'Mariage', href: '#' },
      { name: 'Anniversaire', href: '#' },
    ],
    bornes: [
      { name: 'Photobooth', href: '#' },
      { name: 'Miroir Magique', href: '#' },
      { name: '360 Vidéo ooth', href: '#' },
    ],
    company: [
      { name: 'Tarifs', href: '#' },
      { name: 'Localité', href: '#' },
      { name: 'Blog', href: '#' },
    ],
    blog: [
      { name: 'Claim', href: '#' },
      { name: 'Privacy', href: '#' },
      { name: 'Terms', href: '#' },
    ],
    réservation: [
      { name: 'Claim', href: '#' },
      { name: 'Privacy', href: '#' },
      { name: 'Terms', href: '#' },
    ],
  }
</script>

<template>
    <footer class="bg-gray-900" aria-labelledby="footer-heading">
      <h2 id="footer-heading" class="sr-only">Footer</h2>
      <div class="mx-auto max-w-7xl px-6 py-16 sm:py-24 lg:px-8 lg:py-32">
        <div class="xl:grid xl:grid-cols-3 xl:gap-8">
          <img class="h-56" src="/public/images/logo_white_big.png" alt="Company name" />
          <div class="mt-16 grid grid-cols-2 gap-8 xl:col-span-2 xl:mt-0">
            <div class="md:grid md:grid-cols-2 md:gap-8">
              <div>
                <h3 class="text-sm font-semibold leading-6 text-white">Locations</h3>
                <ul role="list" class="mt-6 space-y-4">
                  <li v-for="item in navigation.locations" :key="item.name">
                    <a :href="item.href" class="text-sm leading-6 text-gray-300 hover:text-white">{{ item.name }}</a>
                  </li>
                </ul>
              </div>
              <div class="mt-10 md:mt-0">
                <h3 class="text-sm font-semibold leading-6 text-white">Nos Bornes</h3>
                <ul role="list" class="mt-6 space-y-4">
                  <li v-for="item in navigation.bornes" :key="item.name">
                    <a :href="item.href" class="text-sm leading-6 text-gray-300 hover:text-white">{{ item.name }}</a>
                  </li>
                </ul>
              </div>
            </div>
            <div class="md:grid md:grid-cols-2 md:gap-8">
              <div>
                <h3 class="text-sm font-semibold leading-6 text-white">SoBoothParis</h3>
                <ul role="list" class="mt-6 space-y-4">
                  <li v-for="item in navigation.company" :key="item.name">
                    <a :href="item.href" class="text-sm leading-6 text-gray-300 hover:text-white">{{ item.name }}</a>
                  </li>
                </ul>
              </div>
              <div class="mt-10 md:mt-0">
                <button type="button" class="rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Réservation</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </footer>
  </template>