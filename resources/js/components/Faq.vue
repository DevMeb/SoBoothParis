<script setup>
  import { Disclosure, DisclosureButton, DisclosurePanel } from '@headlessui/vue'
  import { MinusSmallIcon, PlusSmallIcon } from '@heroicons/vue/24/outline'
  
  const faqs = [
    {
      question: "Est-il possible d'utiliser le photobooth en extérieur ?",
      answer:
        "Les bornes photos et vidéos sont utilisables en extérieur sous certaines conditions météorologiques. Il est recommandé d’avoir un espace couvert dédié à l’animation pour se protéger en cas de pluie.",
    },
    {
      question: "Fournissez-vous des accessoires pour les photos ?",
      answer:
        "Les accessoires sont fournis dans les formules haut de gamme uniquement. Néanmoins, les accessoires restent disponibles en option pour les formules d’entrée de gamme.",
    },
    {
      question: "Le photobooth est-il simple d'utilisation pour les personnes de tout âge ?",
      answer:
        "Oui, nos photobooths sont conçus pour être faciles à utiliser par des personnes de tous âges. Ils sont équipés d'instructions claires et simples, avec des écrans tactiles qui guident l'utilisateur à travers le processus de prise de photo. De plus, notre photomaton est ajustable en hauteur pour s’adapter à la tailles des enfants pour que tout le monde puisse repartir avec sa photo.",
    },
    {
      question: "Jusqu'à quelle date est-il possible de réserver un photomaton ? ",
      answer:
        "Vous pouvez réserver votre borne jusqu’à 48h avant la date de votre événement, sous réserve de disponibilité du modèle souhaité et du personnel. Les réservations de dernières minutes devront être réglées immédiatement. Pour les réservations qui sont faites à l’avance, un acompte de 100€ est suffisant pour bloquer la date de votre événement.",
    },
    {
      question: "Nos invités peuvent-ils voir les photos numériques après l'événement ?",
      answer:
        "Oui, vous recevrez un e-mail après votre événement dans les 7 jours. Vous pourrez ensuite transmettre le lien de la galerie à vos invités par la suite.",
    },
  ]
</script>
<template>
    <div class="mx-auto max-w-7xl px-6 pt-24 sm:py-32 lg:px-8 lg:py-40">
        <div class="mx-auto max-w-4xl divide-y divide-gray-900/10">
          <h2 class="text-3xl font-bold leading-10 tracking-tight text-[#00283d]">FAQ</h2>
          <dl class="mt-10 space-y-6 divide-y divide-gray-900/10">
            <Disclosure as="div" v-for="faq in faqs" :key="faq.question" class="pt-6" v-slot="{ open }">
              <dt>
                <DisclosureButton class="flex w-full items-start justify-between text-left text-[#00283d]">
                  <span class="text-base font-bold leading-7">{{ faq.question }}</span>
                  <span class="ml-6 flex h-7 items-center">
                    <PlusSmallIcon v-if="!open" class="h-6 w-6 text-[#00ac9f]" aria-hidden="true" />
                    <MinusSmallIcon v-else class="h-6 w-6 text-[#00ac9f]" aria-hidden="true" />
                  </span>
                </DisclosureButton>
              </dt>
              <DisclosurePanel as="dd" class="mt-2 pr-12">
                <p class="text-base leading-7 text-[#00283d] font-semibold text-justify">{{ faq.answer }}</p>
              </DisclosurePanel>
            </Disclosure>
          </dl>
        </div>
    </div>
</template>
  
  