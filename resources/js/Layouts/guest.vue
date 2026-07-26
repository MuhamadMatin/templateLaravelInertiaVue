<script setup>
import Navbar from "@/Components/navbar.vue";
import Footer from "@/Components/footer.vue";
</script>

<template>
  <div
    class="bg-[#0a0a0a] text-zinc-100 font-sans selection:bg-zinc-800 selection:text-white"
  >
    <!-- Navbar -->
    <Navbar />

    <!-- Main Content -->
    <div class="flex flex-col min-h-screen">
      <main class="flex-1 flex flex-col">
        <slot />
      </main>
    </div>

    <!-- Footer -->
    <Footer />
  </div>
</template>
