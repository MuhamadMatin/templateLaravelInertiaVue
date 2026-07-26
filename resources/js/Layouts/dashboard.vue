<script setup>
import { Link } from "@inertiajs/vue3";
import { ref } from "vue";
import Sidebar from "@/Components/sidebar.vue";

defineProps({
  title: {
    type: String,
    default: "Dashboard",
  },
});

const isMobileMenuOpen = ref(false);
</script>

<template>
  <div
    class="h-screen w-full overflow-hidden bg-[#0a0a0a] text-zinc-300 font-sans flex relative"
  >
    <!-- Mobile Sidebar -->
    <div
      v-if="isMobileMenuOpen"
      class="fixed inset-0 bg-black/50 z-40 md:hidden"
      @click="isMobileMenuOpen = false"
    ></div>

    <!-- Sidebar toggle -->
    <Sidebar :isOpen="isMobileMenuOpen" />

    <!-- Main  -->
    <main class="flex-1 flex flex-col min-w-0 min-h-0 bg-[#0a0a0a]">
      <header
        class="h-16 flex items-center justify-between px-4 md:px-8 border-b border-zinc-800/50 bg-[#0a0a0a] sticky top-0 z-30"
      >
        <div class="flex items-center gap-4">
          <button
            @click="isMobileMenuOpen = true"
            class="md:hidden text-zinc-400 hover:text-zinc-100"
          >
            <svg
              class="w-6 h-6"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"
              ></path>
            </svg>
          </button>
          <h1 class="text-xl font-semibold text-zinc-100">{{ title }}</h1>
        </div>
        <button
          class="flex items-center gap-2 px-4 py-2 bg-zinc-100 text-zinc-950 text-sm font-medium rounded-lg hover:bg-white transition-colors shadow-sm"
        >
          <svg
            class="w-4 h-4"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 4v16m8-8H4"
            ></path>
          </svg>
          Quick Create
        </button>
      </header>

      <div class="flex-1 p-8 overflow-y-auto">
        <slot />
      </div>
    </main>
  </div>
</template>
