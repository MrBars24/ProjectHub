<template>
  <table class="min-w-full divide-y divide-gray-100">
    <thead class="bg-gray-50/50">
      <tr>
        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Project Name</th>
        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Client</th>
        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Priority</th>
        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Timeline</th>
        <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-100 bg-white">
      <tr v-if="props.isLoading" class="animate-pulse">
        <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-400">Loading projects...</td>
      </tr>
      <tr v-else-if="props.modelValue.length === 0">
        <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">No projects found. Get started by creating one!</td>
      </tr>
      <tr v-for="project in props.modelValue" :key="project.id" class="hover:bg-gray-50/50 transition-colors">
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ project.project_name }}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ project.client_name }}</td>
        <td class="px-6 py-4 whitespace-nowrap">
          <span :class="statusClasses(project.status)" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium">
            {{ project.status }}
          </span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap">
          <span :class="priorityClasses(project.priority)" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium">
            {{ project.priority || 'Medium' }}
          </span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
          {{ project.start_date || '—' }} to {{ project.due_date || '—' }}
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
          <button @click="openViewModal(project)" class="text-gray-400 hover:text-gray-600 transition-colors" title="View Details">
            <EyeIcon class="w-5 h-5 inline" />
          </button>
          <button @click="openEditModal(project)" class="text-blue-500 hover:text-blue-700 transition-colors" title="Edit Project">
            <PencilSquareIcon class="w-5 h-5 inline" />
          </button>
          <button @click="confirmDelete(project)" class="text-red-400 hover:text-red-600 transition-colors" title="Delete Project">
            <TrashIcon class="w-5 h-5 inline" />
          </button>
        </td>
      </tr>
    </tbody>
  </table>
</template>

<script setup>
import {
  EyeIcon,
  PencilSquareIcon,
  TrashIcon,
} from '@heroicons/vue/24/outline';

const emit = defineEmits(["view-modal", "edit-modal", "delete"]);

const props = defineProps({
  isLoading: {
    type: Boolean,
    default: false,
  },
  modelValue: {
    type: [String, Number, Object],
    default: null,
  },
});

const statusClasses = (status) => {
    switch (status) {
        case 'In Progress': return 'bg-blue-100 text-blue-800';
        case 'Planning': return 'bg-yellow-100 text-yellow-800';
        case 'On Hold': return 'bg-gray-100 text-gray-800';
        default: return 'bg-gray-100 text-gray-800';
    }
};

const priorityClasses = (priority) => {
    switch (priority) {
        case 'High': return 'bg-orange-100 text-orange-800';
        case 'Medium': return 'bg-blue-100 text-blue-800';
        case 'Low': return 'bg-gray-100 text-gray-800';
        default: return 'bg-blue-100 text-blue-800';
    }
};

const openViewModal = (project) => {
  emit("view-modal", project);
}

const openEditModal = (project) => {
  emit("edit-modal", project);
}

const confirmDelete = (project) => {
  emit("delete", project);
}
</script>

<style lang="scss" scoped>

</style>