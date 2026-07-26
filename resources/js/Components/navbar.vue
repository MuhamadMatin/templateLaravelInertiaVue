<script setup lang="ts">
import { Link } from "@inertiajs/vue3";
import Logo from "@/Components/logo.vue";
</script>
<template>
  <header
    class="sticky top-0 z-50 w-full border-b border-zinc-800/60 bg-[#0a0a0a]/80 backdrop-blur-md"
  >
    <div
      class="container mx-auto px-4 md:px-6 h-16 flex items-center justify-between"
    >
      <Logo />

      <nav
        class="hidden md:flex items-center gap-8 text-sm font-medium text-zinc-400"
      >
        <Link href="#features" class="hover:text-zinc-100 transition-colors">
          Features
        </Link>
        <Link
          href="#testimonials"
          class="hover:text-zinc-100 transition-colors"
        >
          Testimonials
        </Link>
        <Link href="#pricing" class="hover:text-zinc-100 transition-colors">
          Pricing
        </Link>
      </nav>

      <div class="flex items-center gap-4">
        <Link
          href="#"
          class="hidden md:block text-sm font-medium text-zinc-400 hover:text-zinc-100 transition-colors"
          >Sign In
        </Link>
        <Link
          href="/dashboard"
          class="px-4 py-2 text-sm font-medium bg-zinc-100 text-zinc-950 rounded-full hover:bg-white transition-colors shadow-[0_0_15px_rgba(255,255,255,0.1)]"
        >
          Get Started
        </Link>
      </div>
    </div>
  </header>
</template>
