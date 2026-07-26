<script setup>
import { Head, Link } from "@inertiajs/vue3";
import GuestLayout from "@/Layouts/guest.vue";
import { Icon } from "@iconify/vue";
</script>

<template>
  <GuestLayout>
    <Head title="Register" />

    <div
      class="flex-1 flex flex-col items-center justify-center py-12 px-4 sm:px-6 lg:px-8"
    >
      <div
        class="w-full max-w-md bg-[#111111] border border-zinc-800 rounded-xl p-8 shadow-2xl relative overflow-hidden"
      >
        <!-- Subtle top glow -->
        <div
          class="absolute top-0 left-1/2 -translate-x-1/2 w-32 h-1 bg-white/20 blur-xl"
        ></div>

        <h2
          class="text-2xl font-bold text-center text-white mb-8 tracking-tight"
        >
          Create Your Account
        </h2>

        <div class="grid grid-cols-1 gap-4 mb-6">
          <a
            href=""
            type="button"
            class="flex items-center justify-center gap-2 px-4 py-2 border border-zinc-700/80 rounded-lg hover:bg-zinc-800/50 transition-colors text-sm font-medium text-zinc-300"
          >
            <Icon icon="logos:google-icon" class="w-4 h-4" />
            Google
          </a>
        </div>

        <div class="relative flex items-center justify-center mb-6">
          <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-zinc-800/80"></div>
          </div>
          <div
            class="relative bg-[#111111] px-4 text-xs font-medium text-zinc-500"
          >
            Or
          </div>
        </div>

        <form @submit.prevent="" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-zinc-300 mb-1.5"
              >Name <span class="text-red-500">*</span></label
            >
            <input
              type="text"
              placeholder="Your name"
              class="w-full px-4 py-2 bg-zinc-900/50 border border-zinc-700/80 rounded-lg focus:outline-none focus:border-zinc-500 focus:ring-1 focus:ring-zinc-500 text-zinc-100 placeholder-zinc-600 transition-colors text-sm"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-zinc-300 mb-1.5"
              >Email <span class="text-red-500">*</span></label
            >
            <input
              type="email"
              placeholder="Your email"
              class="w-full px-4 py-2 bg-zinc-900/50 border border-zinc-700/80 rounded-lg focus:outline-none focus:border-zinc-500 focus:ring-1 focus:ring-zinc-500 text-zinc-100 placeholder-zinc-600 transition-colors text-sm"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-zinc-300 mb-1.5"
              >Password <span class="text-red-500">*</span></label
            >
            <input
              type="password"
              placeholder="Password"
              class="w-full px-4 py-2 bg-zinc-900/50 border border-zinc-700/80 rounded-lg focus:outline-none focus:border-zinc-500 focus:ring-1 focus:ring-zinc-500 text-zinc-100 placeholder-zinc-600 transition-colors text-sm"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-zinc-300 mb-1.5"
              >Confirm Password <span class="text-red-500">*</span></label
            >
            <input
              type="password"
              placeholder="Confirm Password"
              class="w-full px-4 py-2 bg-zinc-900/50 border border-zinc-700/80 rounded-lg focus:outline-none focus:border-zinc-500 focus:ring-1 focus:ring-zinc-500 text-zinc-100 placeholder-zinc-600 transition-colors text-sm"
            />
          </div>

          <button
            type="submit"
            class="w-full py-2.5 px-4 bg-zinc-100 text-zinc-950 font-semibold rounded-lg hover:bg-white transition-all duration-200 mt-6 shadow-[0_0_15px_rgba(255,255,255,0.1)] hover:shadow-[0_0_20px_rgba(255,255,255,0.2)] active:scale-[0.98]"
          >
            Submit
          </button>
        </form>

        <p class="mt-8 text-center text-sm text-zinc-400">
          Already Have Account?
          <Link
            href="/login"
            class="text-white font-medium hover:underline underline-offset-4"
            >Sign-In</Link
          >
        </p>
      </div>
    </div>
  </GuestLayout>
</template>
