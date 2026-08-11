<template>
  <div class="flex-1 flex flex-col lg:pl-0">

    <header class="sticky top-0 z-40 h-16 bg-white border-b border-gray-100 flex items-center justify-between px-4 md:px-6 shadow-sm">

      <button
        @click="isSidebarOpen = !isSidebarOpen"
        class="p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100 lg:hidden focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500"
        aria-label="Toggle Sidebar"
      >
        <Bars3Icon class="w-6 h-6" aria-hidden="true" />
      </button>

      <div class="flex items-center space-x-4 ml-auto">

        <div class="relative hidden md:block">
          <span class="absolute inset-y-0 left-0 flex items-center pl-3">
            <MagnifyingGlassIcon class="w-4 h-4 text-gray-400" aria-hidden="true"/>
          </span>
          <input type="search" placeholder="Search..." class="w-64 py-2 pl-9 pr-4 text-sm bg-gray-100 rounded-full border-none focus:ring-blue-500 focus:ring-1 focus:bg-white"/>
        </div>

        <div class="flex items-center space-x-3 border-l border-gray-200 pl-4">
          <img class="w-9 h-9 rounded-full" src="https://api.dicebear.com/8.x/adventurer/svg?seed=Felix" alt="User Avatar">
          <span class="font-medium text-gray-700 text-sm hidden sm:block">Felix Brandt</span>
        </div>

        <button
          @click="onLogout"
          class="inline-flex cursor-pointer items-center px-3 py-2 border border-gray-200 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 hover:text-red-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors"
          title="Sign out"
        >
          <ArrowRightOnRectangleIcon class="w-4 h-4 sm:mr-1.5" aria-hidden="true" />
          <span class="hidden sm:inline">Logout</span>
        </button>

      </div>
    </header>

    <main class="flex-1 p-6 md:p-10 bg-gray-50 overflow-y-auto">
      <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">{{ pageTitle }}</h1>
      </div>

      <router-view />

    </main>
  </div>
</template>

<script setup>
const props = defineProps({
  pageTitle: {
    type: String,
    default: ""
  },
  isSidebarOpen: {
    type: Boolean,
    default: false
  }
});

import {
  ArrowRightOnRectangleIcon,
  Bars3Icon,
  MagnifyingGlassIcon,
} from '@heroicons/vue/24/outline';

const emit = defineEmits(["logout"]);

const onLogout = () => {
  emit("logout");
}
</script>

<style lang="scss" scoped>

</style>