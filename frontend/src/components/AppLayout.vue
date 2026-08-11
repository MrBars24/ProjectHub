<template>
  <div class="min-h-screen flex bg-gray-50">

    <aside
      class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-100 transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0"
      :class="{' -translate-x-full': !isSidebarOpen}"
    >
      <div class="flex items-center h-16 px-6 border-b border-gray-100">
        <span class="text-xl font-bold text-gray-900">ProjectHub</span>
      </div>

      <nav class="px-4 py-6 space-y-2">
        <router-link
          to="/dashboard"
          class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors"
          active-class="bg-blue-50 text-blue-700"
          exact-active-class="bg-blue-50 text-blue-700"
          inactive-class="text-gray-700 hover:bg-gray-100 hover:text-gray-900"
        >
          <Squares2X2Icon class="w-5 h-5 mr-3" aria-hidden="true" />
          Dashboard
        </router-link>

        <router-link
          to="/projects"
          class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors"
          active-class="bg-blue-50 text-blue-700"
          inactive-class="text-gray-700 hover:bg-gray-100 hover:text-gray-900"
        >
          <FolderIcon class="w-5 h-5 mr-3" aria-hidden="true" />
          Projects
        </router-link>

        <router-link
          to="/settings"
          class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors"
          active-class="bg-blue-50 text-blue-700"
          inactive-class="text-gray-700 hover:bg-gray-100 hover:text-gray-900"
        >
          <Cog6ToothIcon class="w-5 h-5 mr-3" aria-hidden="true" />
          Settings
        </router-link>
      </nav>
    </aside>

    <AppHeader :isSidebarOpen="isSidebarOpen" @logout="handleLogout" :pageTitle="pageTitle" />

    <div
      v-if="isSidebarOpen"
      @click="isSidebarOpen = false"
      class="fixed inset-0 z-30 bg-gray-600 bg-opacity-50 transition-opacity lg:hidden"
      aria-hidden="true"
    ></div>

  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import AppHeader from './AppHeader.vue';

// Import Heroicons
import {
  ArrowRightOnRectangleIcon,
  Squares2X2Icon,
  FolderIcon,
  Cog6ToothIcon,
} from '@heroicons/vue/24/outline';

// State for mobile sidebar toggle
const isSidebarOpen = ref(false);

// Get current route to dynamically set page title
const router = useRouter();
const route = useRoute();
const pageTitle = computed(() => route.meta.title || 'Welcome');

const handleLogout = () => {
    // Clear the stored Passport token
    localStorage.removeItem('access_token');
    // Redirect back to login screen
    router.push('/login');
};

</script>