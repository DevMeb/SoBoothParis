<script setup>
  import { Disclosure, DisclosureButton, DisclosurePanel } from '@headlessui/vue'
  import { MinusSmallIcon, PlusSmallIcon } from '@heroicons/vue/24/outline'
  
  const props = defineProps({
    faqs: {
      type: Array,
      required: true,
    },
  });
</script>
<template>
    <div class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
        <div class="mx-auto max-w-4xl divide-y divide-gray-900/10">
          <h2 class="text-3xl font-bold leading-10 tracking-tight text-[#00283d]">FAQ</h2>
          <dl class="mt-10 space-y-6 divide-y divide-gray-900/10">
            <Disclosure as="div" v-for="faq in faqs" :key="faq.question" class="pt-6" v-slot="{ open }">
              <dt>
                <DisclosureButton class="flex w-full items-start justify-between text-left text-[#00283d]">
                  <span class="text-xl font-bold leading-7">{{ faq.question }}</span>
                  <span class="ml-6 flex h-7 items-center">
                    <PlusSmallIcon v-if="!open" class="h-6 w-6 text-[#00ac9f]" aria-hidden="true" />
                    <MinusSmallIcon v-else class="h-6 w-6 text-[#00ac9f]" aria-hidden="true" />
                  </span>
                </DisclosureButton>
              </dt>
              <DisclosurePanel as="dd" class="mt-2 pr-12">
                <p v-html="faq.answer" class="text-lg leading-7 text-[#00283d] font-semibold text-justify"></p>
              </DisclosurePanel>
            </Disclosure>
          </dl>
        </div>
    </div>
</template>
  
  