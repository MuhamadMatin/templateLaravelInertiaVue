<script setup lang="ts">
import { Link } from "@inertiajs/vue3";
import { ref } from "vue";
import { Icon } from "@iconify/vue";
import Logo from "@/Components/logo.vue";

defineProps({
  isOpen: {
    type: Boolean,
    default: false,
  },
});

const isProfileDropdownOpen = ref(false);

const sidebarItems = [
  {
    section: "Home",
    items: [
      {
        component: "Dashboard",
        url: "/",
        icon: "lucide:home",
      },
      {
        component: "Lifecycle",
        url: "/lifecycle",
        icon: "lucide:refresh-cw",
      },
      {
        component: "Analytics",
        url: "/analytics",
        icon: "lucide:pie-chart",
      },
      {
        component: "Projects",
        url: "/projects",
        icon: "lucide:folder",
      },
      {
        component: "Teams",
        url: "/teams",
        icon: "lucide:users",
      },
    ],
  },
  {
    section: "Documents",
    items: [
      {
        component: "Data Library",
        url: "/data-library",
        icon: "lucide:database",
      },
      {
        component: "Reports",
        url: "/reports",
        icon: "lucide:file-text",
      },
      {
        component: "Words",
        url: "/words",
        icon: "lucide:file-edit",
      },
    ],
  },
];

const profileItems = [
  {
    item: "Account",
    url: "account",
    icon: "lucide:profile",
  },
  {
    item: "Billing",
    url: "billing",
    icon: "lucide:visa-card",
  },
  {
    item: "Notifications",
    url: "notification",
    icon: "lucide:visa-card",
  },
];
</script>

<template>
  <aside
    :class="[
      'w-64 bg-[#111111] border-r border-zinc-800/50 flex flex-col justify-between shrink-0 overflow-y-auto',
      'fixed inset-y-0 left-0 z-50 transform transition-transform duration-300 ease-in-out md:relative md:translate-x-0',
      isOpen ? 'translate-x-0' : '-translate-x-full',
    ]"
  >
    <div>
      <!-- Logo -->
      <Logo />

      <!-- Navigation -->
      <div class="p-4 space-y-6">
        <div v-for="group in sidebarItems" :key="group.section">
          <div
            class="px-3 mb-2 text-xs font-semibold text-zinc-500 tracking-wider"
          >
            {{ group.section }}
          </div>
          <nav class="space-y-0.5">
            <Link
              v-for="item in group.items"
              :key="item.component"
              :href="item.url"
              class="flex items-center gap-3 px-3 py-2 rounded-lg text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/30 transition-colors"
            >
              <Icon :icon="item.icon" class="w-4 h-4 shrink-0" />
              {{ item.component }}
            </Link>
          </nav>
        </div>
      </div>
    </div>

    <!-- Bottom Section -->
    <div class="p-4 border-t border-zinc-800/50 space-y-4">
      <nav class="space-y-0.5">
        <a
          href="#"
          class="flex items-center gap-3 px-3 py-2 rounded-lg text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/30 transition-colors"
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
              d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
            ></path>
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
            ></path>
          </svg>
          Settings
        </a>
        <a
          href="#"
          class="flex items-center gap-3 px-3 py-2 rounded-lg text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/30 transition-colors"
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
              d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
            ></path>
          </svg>
          Get Help
        </a>
      </nav>

      <!-- User Profile -->
      <div class="relative">
        <!-- Dropdown Menu -->
        <div
          v-if="isProfileDropdownOpen"
          class="absolute bottom-full left-0 w-full mb-2 bg-[#111111] border border-zinc-800 rounded-xl shadow-lg shadow-black/50 overflow-hidden z-50 text-sm"
        >
          <!-- Header -->
          <div
            class="p-3 border-b border-zinc-800/50 flex items-center gap-3 hover:bg-zinc-800/30 hover:border-zinc-700/50 transition-colors cursor-pointer"
          >
            <img
              src="https://i.pravatar.cc/150?u=a042581f4e29026704d"
              class="w-8 h-8 rounded-full object-cover"
            />
            <div class="flex-1 min-w-0">
              <div class="font-medium text-zinc-200 truncate">John Doe</div>
              <div class="text-xs text-zinc-500 truncate">john@acme.inc</div>
            </div>
          </div>
          <!-- Menu Items -->
          <div class="p-1">
            <a
              v-for="items in profileItems"
              :key="items.item"
              :href="items.url"
              class="w-full flex items-center gap-2 px-2 py-1.5 rounded-lg text-zinc-300 hover:bg-zinc-800/50 hover:text-zinc-100 transition-colors"
            >
              <Icon :icon="items.icon" class="w-4 h-4 shrink-0" />
              {{ items.item }}
            </a>
          </div>
          <!-- Log out -->
          <div class="p-1 border-t border-zinc-800/50">
            <a
              href="#"
              class="w-full flex items-center gap-2 px-2 py-1.5 rounded-lg text-white bg-red-700 hover:bg-red-800 hover:text-zinc-100 transition-colors cursor-pointer"
            >
              <svg
                class="w-4 h-4 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                ></path>
              </svg>
              Log out
            </a>
          </div>
        </div>

        <!-- Overlay to close dropdown -->
        <div
          v-if="isProfileDropdownOpen"
          class="fixed inset-0 z-40"
          @click="isProfileDropdownOpen = false"
        ></div>

        <!-- Trigger Button -->
        <div
          @click="isProfileDropdownOpen = !isProfileDropdownOpen"
          class="relative z-50 flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-zinc-800/30 transition-colors cursor-pointer border border-transparent hover:border-zinc-700/50"
        >
          <img
            src="https://i.pravatar.cc/150?u=a042581f4e29026704d"
            alt="User Profile"
            class="w-8 h-8 rounded-full object-cover border border-zinc-700"
          />
          <div class="flex-1 min-w-0">
            <div class="text-sm font-medium text-zinc-200 truncate">
              John Doe
            </div>
            <div class="text-xs text-zinc-500 truncate">john@acme.inc</div>
          </div>
          <svg
            class="w-4 h-4 text-zinc-500 shrink-0"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"
            ></path>
          </svg>
        </div>
      </div>
    </div>
  </aside>
</template>
