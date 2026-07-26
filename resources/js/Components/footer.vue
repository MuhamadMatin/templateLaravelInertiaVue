<script setup lang="ts">
import { Link } from "@inertiajs/vue3";
import { Icon } from "@iconify/vue";
const footerLinks = [
  {
    title: "Products",
    links: [
      { name: "Conversation", url: "#" },
      { name: "Code Generation", url: "#" },
      { name: "Article Writer", url: "#" },
      { name: "Blog Title", url: "#" },
      { name: "Background Removal", url: "#" },
      { name: "Object Removal", url: "#" },
    ],
  },
  {
    title: "Company",
    links: [
      { name: "About", url: "#" },
      { name: "Contact", url: "#" },
    ],
  },
  {
    title: "Legal",
    links: [
      { name: "Privacy Policy", url: "#" },
      { name: "Terms of Service", url: "#" },
      { name: "Status", url: "#" },
    ],
  },
];
</script>

<template>
  <footer class="border-t border-zinc-800/60 bg-[#0a0a0a] pt-16 pb-8">
    <div class="container mx-auto px-4 md:px-6">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 justify-between">
        <span>
          <Link href="/" class="flex items-center gap-2 mb-4">
            <div
              class="w-6 h-6 rounded-full bg-zinc-100 flex items-center justify-center"
            >
              <div class="w-2 h-2 rounded-full bg-[#111111]"></div>
            </div>
            <span class="font-bold tracking-tight">Acme SaaS</span>
          </Link>
          <p class="text-sm text-zinc-500 leading-relaxed max-w-xs">
            The fastest way to build, ship, and scale your own suite of
            AI-powered tools.
          </p>
        </span>

        <div class="grid grid-cols-1 md:grid-cols-3">
          <span v-for="section in footerLinks" :key="section.title">
            <h4 class="font-semibold text-zinc-100 mb-4">
              {{ section.title }}
            </h4>
            <ul class="space-y-3 text-sm text-zinc-500">
              <li v-for="link in section.links" :key="link.name">
                <a
                  :href="link.url"
                  class="hover:text-zinc-300 transition-colors"
                  >{{ link.name }}</a
                >
              </li>
            </ul>
          </span>
        </div>
      </div>

      <div
        class="mt-16 pt-8 border-t border-zinc-800/60 flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-zinc-500"
      >
        <p>© 2026 Acme SaaS. All rights reserved.</p>
        <div class="flex items-center gap-4">
          <a href="#" class="hover:text-zinc-300"
            ><Icon icon="mdi:twitter" class="w-5 h-5"
          /></a>
          <a href="#" class="hover:text-zinc-300"
            ><Icon icon="mdi:github" class="w-5 h-5"
          /></a>
          <a href="#" class="hover:text-zinc-300"
            ><Icon icon="mdi:discord" class="w-5 h-5"
          /></a>
        </div>
      </div>
    </div>
  </footer>
</template>
