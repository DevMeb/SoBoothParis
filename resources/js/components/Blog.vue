<template>
    <div class="bg-white py-24 sm:py-32">
      <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <!-- En-tête -->
        <div class="mx-auto max-w-2xl text-center">
          <h2 class="text-balance text-4xl font-semibold tracking-tight text-gray-900 sm:text-5xl">
            Blog So Booth Paris.
          </h2>
          <p class="mt-2 text-lg text-gray-600">
            Découvrez nos conseils, astuces et inspirations pour réussir votre événement grâce à nos solutions Photobooth,
            Miroir Magique et 360 Vidéo Booth.
            Pour plus d'infos, visitez nos pages dédiées.
          </p>
        </div>
  
        <!-- Liste des articles -->
        <div class="mx-auto mt-16 grid max-w-2xl auto-rows-fr grid-cols-1 gap-8 sm:mt-20 lg:mx-0 lg:max-w-none lg:grid-cols-3">
          <article
            v-for="post in posts"
            :key="post.id"
            class="relative isolate flex flex-col justify-end overflow-hidden rounded-2xl bg-gray-900 px-8 pb-8 pt-80 sm:pt-48 lg:pt-80"
          >
            <img :src="post.image_url" alt="" class="absolute inset-0 -z-10 w-full h-full object-cover" />
            <div class="absolute inset-0 -z-10 bg-gradient-to-t from-gray-900 via-gray-900/40"></div>
            <div class="absolute inset-0 -z-10 rounded-2xl ring-1 ring-inset ring-gray-900/10"></div>
  
            <div class="flex flex-wrap items-center gap-y-1 overflow-hidden text-sm text-gray-300">
              <time :datetime="post.datetime" class="mr-8">{{ post.created_at }}</time>
            </div>
            
            <h3 class="mt-3 text-lg font-semibold text-white">
              <a :href="post.slug">
                <span class="absolute inset-0"></span>
                {{ post.title }}
              </a>
            </h3>
          </article>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  const props = defineProps(['posts']);
  </script>
  