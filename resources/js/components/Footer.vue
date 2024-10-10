<script setup>
const navigation = {
  bornes: [
    { name: 'Photobooth', href: '#' },
    { name: 'Miroir magique', href: '#' },
    { name: '360 Vidéo booth', href: '#' },
  ],
  services: [
    { name: 'Entreprise', href: '#' },
    { name: 'Mariage', href: '#' },
    { name: 'Anniversaire', href: '#' },
  ],
  support: [
    { name: 'Tarifs', href: '#' },
    { name: 'Localité', href: '#' },
    { name: 'Blog', href: '#' },
  ],
  legal: [
    { name: 'CGU', href: '#' },
    { name: 'CGV', href: '#' },
    { name: 'Mentions légales', href: '#' },
  ],
}
</script>

<template>
  <div class="section_base lg:p-12 bg-color-black text-white py-4">
    <!-- Conteneur pour le texte "À propos de nous" et la navigation -->
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start w-full gap-sm md:gap-base">
      <!-- À propos de nous -->
      <div class="lg:w-1/3 flex flex-col gap-sm md:gap-base">
        <h3 class="title_base text-color-white text-xs_mobile md:text-xl lg:text-lg lg:text-left font-normal">
          À propos de nous
        </h3>
        <p class="p_white font-sf-pro text-color-white text-xs md:text-sm lg:text-base">
          Née d'une passion pour immortaliser la joie, So Booth Paris donne vie à vos moments les plus précieux.
          Chaque sourire raconte une histoire, votre histoire. Nous mettons notre cœur dans chaque détail,
          assurant des photos d'exception et une expérience remplie d'émotion.
        </p>
      </div>
    
      <!-- Navigation -->
      <div class="lg:w-2/3 grid grid-cols-2 lg:grid-cols-4 gap-sm md:gap-base mt-8 lg:mt-0">
        <div class="mx-auto text-center" v-for="(category, categoryName) in navigation" :key="categoryName">
          <h3 class="title_base text-white text-xs_mobile md:text-xl lg:text-lg font-bold capitalize mb-4">
            {{ categoryName }}
          </h3>
          <ul class="space-y-4">
            <li v-for="link in category" :key="link.name">
              <a :href="link.href" class="p_white font-raleway text-xs md:text-sm lg:text-base">{{ link.name }}</a>
            </li>
          </ul>
        </div>
      </div>
    
    </div>

    <hr class="hidden lg:block w-full border-t-2 border-white">

    <div class="flex flex-col lg:flex-row lg:justify-between gap-y-xs lg:w-full text-center">
      <div class="flex flex-col gap-y-xs">
        <h3 class="title_base text-white text-xs_mobile md:text-xl lg:text-lg lg:text-left">Inscrivez-vous à notre newsletter</h3>
        <p class="p_white font-raleway text-xs md:text-sm lg:text-base text-center whitespace-nowrap	">Recevez un bon de réduction en vous inscrivant à la newsletter.</p>
      </div>

      <div class="flex flex-col gap-y-xs lg:flex-row lg:w-1/3 lg:gap-x-2">
        <input type="email" placeholder="Entrez votre adresse mail" class="w-full p-2 rounded mt-4 bg-[#a6a6a6] text-white placeholder-white placeholder:text-center " />
        <button class="button_base uppercase w-1/3 lg:w-full mt-2 mx-auto block">S'inscrire</button>
      </div>
      
      
    </div>

    <hr class="hidden lg:block w-full border-t-2 border-white">

    
    <div class="flex flex-col lg:flex-row lg:flex-row-reverse lg:w-full lg:justify-between gap-y-xs text-center">
      <div class="flex space-x-3 justify-center">
        <slot name="social-icons"></slot>
      </div>
      <p class="mt-4 p_white font-raleway text-xs md:text-sm lg:text-base text-center whitespace-nowrap">
        Copyrights © {{ new Date().getFullYear() }} So Booth Paris. Tous droits réservés.
      </p>
    </div>
  </div>
  <!--
  <footer class="bg-gradient-to-r from-color-start to-color-end" aria-labelledby="footer-heading">
    <h2 id="footer-heading" class="sr-only">Footer</h2>
    <div class="mx-auto max-w-7xl px-6 pb-8 pt-20 sm:pt-24 lg:px-8 lg:pt-32">
      <div class="xl:grid xl:grid-cols-3 xl:gap-8">
        <div class="grid grid-cols-2 gap-8 xl:col-span-2">
          <div class="md:grid md:grid-cols-2 md:gap-8">
            <div>
              <h3 class="text-sm font-semibold leading-6 text-white">Bornes</h3>
              <ul role="list" class="mt-6 space-y-4">
                <li v-for="item in navigation.bornes" :key="item.name">
                  <a :href="item.href" class="text-sm leading-6 text-gray-300 hover:text-white">{{ item.name }}</a>
                </li>
              </ul>
            </div>
            <div class="mt-10 md:mt-0">
              <h3 class="text-sm font-semibold leading-6 text-white">Services</h3>
              <ul role="list" class="mt-6 space-y-4">
                <li v-for="item in navigation.services" :key="item.name">
                  <a :href="item.href" class="text-sm leading-6 text-gray-300 hover:text-white">{{ item.name }}</a>
                </li>
              </ul>
            </div>
          </div>
          <div class="md:grid md:grid-cols-2 md:gap-8">
            <div>
              <h3 class="text-sm font-semibold leading-6 text-white">Support</h3>
              <ul role="list" class="mt-6 space-y-4">
                <li v-for="item in navigation.support" :key="item.name">
                  <a :href="item.href" class="text-sm leading-6 text-gray-300 hover:text-white">{{ item.name }}</a>
                </li>
              </ul>
            </div>
            <div class="mt-10 md:mt-0">
              <h3 class="text-sm font-semibold leading-6 text-white">Legal</h3>
              <ul role="list" class="mt-6 space-y-4">
                <li v-for="item in navigation.legal" :key="item.name">
                  <a :href="item.href" class="text-sm leading-6 text-gray-300 hover:text-white">{{ item.name }}</a>
                </li>
              </ul>
            </div>
          </div>
        </div>
        <div class="mt-10 xl:mt-0">
          <h3 class="text-sm font-semibold leading-6 text-white">Inscrivez-vous à notre newsletter</h3>
          <p class="mt-2 text-sm leading-6 text-gray-300">Recevez un bon de réduction en vous inscrivant à la newsletter.</p>
          <form class="mt-6 sm:flex sm:max-w-md">
            <label for="email-address" class="sr-only">Email address</label>
            <input type="email" name="email-address" id="email-address" autocomplete="email" required="" class="w-full min-w-0 appearance-none rounded-md border-0 bg-white/5 px-3 py-1.5 text-base text-white shadow-sm ring-1 ring-inset ring-white/10 placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:w-64 sm:text-sm sm:leading-6 xl:w-full" placeholder="Entrer votre adresse mail" />
            <div class="mt-4 sm:ml-4 sm:mt-0 sm:flex-shrink-0">
              <button type="submit" class="flex w-full items-center justify-center rounded-md bg-color-button px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">S'inscrire</button>
            </div>
          </form>
        </div>
      </div>
      <div class="mt-16 border-t border-white/10 pt-8 sm:mt-20 md:flex md:items-center md:justify-between lg:mt-24">
        <div class="flex space-x-6 md:order-2">
          <a v-for="item in navigation.social" :key="item.name" :href="item.href" class="text-gray-500 hover:text-gray-400">
            <span class="sr-only">{{ item.name }}</span>
            <component :is="item.icon" class="h-6 w-6" aria-hidden="true" />
          </a>
        </div>
        <p class="mt-8 text-xs leading-5 text-gray-400 md:order-1 md:mt-0">Copyrights &copy; 2024 So Booth Paris, Tous droits réservés. Made with &hearts; by DevMeb</p>
      </div>
    </div>
  </footer>
  -->
</template>