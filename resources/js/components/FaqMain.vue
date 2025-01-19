<template>
    <div class="bg-gray-900">
      <div class="mx-auto max-w-7xl px-6 py-24 sm:py-32 lg:px-8 lg:py-40">
        <div class="mx-auto max-w-4xl divide-y divide-white/10">
          <h2 class="text-4xl font-semibold tracking-tight text-white sm:text-5xl">Questions fréquemment posées</h2>
          <dl class="mt-10 space-y-6 divide-y divide-white/10">
            <Disclosure as="div" v-for="faq in faqs" :key="faq.question" class="pt-6" v-slot="{ open }">
              <dt>
                <DisclosureButton class="flex w-full items-start justify-between text-left text-white">
                  <span class="text-base/7 font-semibold">{{ faq.question }}</span>
                  <span class="ml-6 flex h-7 items-center">
                    <PlusSmallIcon v-if="!open" class="size-6" aria-hidden="true" />
                    <MinusSmallIcon v-else class="size-6" aria-hidden="true" />
                  </span>
                </DisclosureButton>
              </dt>
              <DisclosurePanel as="dd" class="mt-2 pr-12">
                <p v-html="faq.answer" class="text-base/7 text-gray-300"></p>
              </DisclosurePanel>
            </Disclosure>
          </dl>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { Disclosure, DisclosureButton, DisclosurePanel } from '@headlessui/vue'
  import { MinusSmallIcon, PlusSmallIcon } from '@heroicons/vue/24/outline'
  
  const faqs = [
    {
        question: "Quel est votre service dʼanimation le plus vendu ?",
        answer: "Le service dʼanimation la plus populaire pour un mariage ou une fête est notre Photobooth.",
    },
    {
        question: "Quel acompte dois-je payer ?",
        answer: "Nous prenons entre 20% et 30% du montant total pour garantir la date de location de votre borne.",
    },
    {
        question: "La livraison et lʼinstallation sont-ils payant ?",
        answer: "Nous avons des locaux dans toute lʼÎle-de-France qui nous permettent de couvrir toute la région, de sorte que nous n'avons pas besoin de facturer les livraisons. Pour les évènements en dehors de lʼÎle-de-France un supplément vous sera facturé. Certains évènements sur Paris peuvent être facturés en supplément dans le cas dʼun transport ou installation complexe hors du commun.",
    },
    {
        question: "Quelle est lʼespace nécessaire pour lʼanimation ?",
        answer: "Avec le Photobooth et le Miroir Magique, il faut prévoir 2,4 m (hauteur) x 2,5 m (Largeur) x 3 m (Longueur) afin de profiter des animations dans de bonnes conditions. Pour le 360 vidéobooth, il faut prévoir 3 m (hauteur) x 5 m (Largeur) x 5 m (Longueur). Chaque service aura besoin d'une prise standard à moins de 3m.",
    },
    {
        question: "Combien de temps vous faut-il pour installer le photomaton ?",
        answer: "En fonction du service et option choisie, cela peut nous prendre de 1h à 2h pour mettre en place, nous arriverons sur place au moins 2 heures avant le début de la prestation. Le temps dʼinstallation nʼest pas compris dans le temps dʼexécution de la prestation.",
    },
    {
        question: "À quoi servent les heures d'inactivité ?",
        answer: "Parfois, il n'est pas toujours possible d'installer ou de désinstaller le photomaton directement avant ou après un événement. Par exemple, si vous avez besoin que le stand soit mis en place à 18 heures, mais que vous ne voulez pas qu'il fonctionne avant 21 heures, cela sera facturé à 3 heures d'inactivité en plus des frais de location. Les heures d'inactivité sont facturées à 30€ par heure.",
    },
    {
        question: "Récupérons-nous une copie numérique des photos prises au stand ?",
        answer: "Oui, vous recevrez un e-mail après votre événement dans les 3 jours.",
    },
    {
        question: "Nos invités peuvent-ils voir les images après l'événement ?",
        answer: "Oui, après votre événement, nous envoyons un lien wetransfer pour que vous et vos invités puissiez voir les images et/ou vidéos.",
    },
    {
        question: "Quelles imprimantes utilisez-vous ?",
        answer: "Nous utilisons des imprimantes de sublimation de colorant thermique, les mêmes que les entreprises de traitement de photos, les meilleures de l'industrie. Grâce à notre <strong>imprimante professionnelle</strong>, chaque photo ne prend que 9,6 secondes pour être imprimée. Cʼest la plus rapide et la plus fiable du marché de la <strong>location de borne photo</strong>, offrant une qualité dʼimage exceptionnelle qui perdure dans le temps.",
    },
    {
        question: "Quelles caméras vos cabines utilisent-elles ?",
        answer: "Nos cabines photo utilisent des appareils photo reflex professionnels haut de gamme, ce qui donne des images de qualité nette.",
    },
    {
        question: "Comment fonctionne le livre d'or ?",
        answer: "Nous avons configuré le photobooth pour imprimer 2 copies de chaque photo (à la fois personnalisées avec votre nom et la date de votre mariage/fête), 1 pour vos invités et 1 pour votre livre d'or. Nous apportons des stylos gel et encourageons vos invités à laisser des messages à côté de leurs photos. Nous nous assurerons que le livre est terminé à un niveau élevé et nous vous le livrerons à la main à la fin de la location du photobooth en parfait ordre.",
    },
    {
        question: "Comment personnaliser mon filtre ?",
        answer: `Créer votre filtre personnalisé est une étape importante dans la location 
                de votre photobooth. So Booth Paris vous simplifie la vie, en vous 
                proposant plusieurs solutions : <br/><br/>

                <ul class='list-disc !px-10'>
                    <li>
                        <strong class="underline">Une plaquette de template :</strong> Nous avons créé pour vous une plaquette 
                        unique et 100% gratuite. Retrouvez plus de <strong>150 thèmes de filtres</strong> réalisés 
                        par nos graphistes, et customisez-le avec le texte de votre choix !
                        La personnalisation du filtre commence à partir de la <strong>sélection de la police</strong>, 
                        de la <strong>taille</strong>, de la <strong>couleur</strong> jusquʼau <strong>choix du format</strong>. 
                        <strong>12 formats photos</strong> sont disponibles pour créer un filtre unique à vos goûts.
                    </li> <br/>
                    <li>
                        <strong class="underline">La création sur-mesure :</strong> Pour ceux qui veulent une création 100% 
                        originale, nos graphistes ont la solution !
                        Confiez-leur votre projet, ils 
                        se chargeront de vous concocter le <strong>modèle de vos rêves</strong> en fonction de 
                        vos besoins !
                    </li>
                </ul>`,
    },
    {
        question: "Les impressions sont-elles illimitées ?",
        answer: "Chez So Booth Paris, nous croyons en la simplicité et la satisfaction totale de nos clients. Nous comprenons que chaque événement est unique, avec des besoins spécifiques en termes de nombre de photos. Plutôt que de vous limiter à un certain nombre de tirages, nous vous offrons la liberté de capturer autant de souvenirs que vous le souhaitez, sans jamais vous soucier du compteur. Cʼest pourquoi nous avons décidé que les tirages photos seront en illimités peut importe la formule choisie. Nos solutions d'impression illimitée vous offrent la tranquillité d'esprit et une expérience inégalée. Offrez à vos invités le plaisir de repartir avec autant de souvenirs qu'ils le souhaitent, sans contraintes.",
    },
    {
        question: "Peut-on enlever le logo So Booth Paris du contour photo ?",
        answer: "Oui vous pouvez retirer nos logos de votre contour en sélectionnant notre option « Marque Blanche » à 30€ seulement.",
    },
    {
        question: "Jusquʼà quand puis-je réserver un photomaton ?",
        answer: "Vous avez la possibilité de réserver votre photobooth jusqu'à 24 heures avant votre événement, sous réserve que le modèle choisi et le personnel soit disponible.",
    },
];

  </script>