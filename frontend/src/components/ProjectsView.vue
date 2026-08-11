<template>
  <div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div class="relative max-w-sm w-full">
        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
          <MagnifyingGlassIcon class="w-4 h-4 text-gray-400" aria-hidden="true" />
        </span>
        <input
          v-model="searchQuery"
          @input="handleSearchInput"
          type="search"
          placeholder="Search projects or clients..."
          class="block w-full pl-9 pr-4 py-2 bg-white border border-gray-200 rounded-lg text-sm text-gray-900 focus:ring-2 focus:ring-blue-500 focus:outline-none transition-colors"
        />
      </div>

      <button
        @click="openCreateModal"
        class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors shrink-0"
      >
        <PlusIcon class="w-4 h-4 mr-2" />
        New Project
      </button>
    </div>

    <div v-if="feedbackMessage" :class="feedbackClass" class="p-4 rounded-lg text-sm border">
      {{ feedbackMessage }}
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <ProjectsTable
          v-model="projects"
          :isLoading="isLoading"
          @view-modal="openViewModal"
          @edit-modal="openEditModal"
          @delete="confirmDelete"
        />
      </div>
    </div>

    <div v-if="isFormModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-600 bg-opacity-50 p-4">
      <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-gray-100 space-y-6">
        <div class="flex items-center justify-between border-b border-gray-100 pb-4">
          <h3 class="text-lg font-bold text-gray-900">{{ isEditing ? 'Edit Project' : 'Create New Project' }}</h3>
          <button @click="isFormModalOpen = false" class="text-gray-400 hover:text-gray-600">
            <XMarkIcon class="w-6 h-6" />
          </button>
        </div>

        <ProjectForm v-model="form" :isSubmitting="isSubmitting" @submit="submitForm" @close="onCloseForm" />
      </div>
    </div>

    <div v-if="isViewModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-600 bg-opacity-50 p-4">
      <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-100 space-y-6">
        <div class="flex items-center justify-between border-b border-gray-100 pb-4">
          <h3 class="text-lg font-bold text-gray-900">Project Details</h3>
          <button @click="isViewModalOpen = false" class="text-gray-400 hover:text-gray-600">
            <XMarkIcon class="w-6 h-6" />
          </button>
        </div>
        <ProjectView v-model="selectedProject" />
        <div class="flex justify-end pt-4 border-t border-gray-100">
          <button @click="isViewModalOpen = false" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200">Close</button>
        </div>
      </div>
    </div>

    <div v-if="isDeleteModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-600 bg-opacity-50 p-4">
      <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl border border-gray-100 space-y-6 text-center">
        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-50 text-red-600">
          <TrashIcon class="w-6 h-6" />
        </div>
        <div>
          <h3 class="text-lg font-bold text-gray-900">Delete Project</h3>
          <p class="text-sm text-gray-500 mt-2">
            Are you sure you want to delete <span class="font-semibold text-gray-800">"{{ projectToDelete?.project_name }}"</span>? This action cannot be undone.
          </p>
        </div>
        <div class="flex space-x-3 justify-center pt-2">
          <button @click="isDeleteModalOpen = false" class="flex-1 px-4 py-2 border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</button>
          <button @click="executeDelete" :disabled="isDeleting" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700 disabled:opacity-50">
            {{ isDeleting ? 'Deleting...' : 'Delete' }}
          </button>
        </div>
      </div>
    </div>

  </div>
</template>
<script setup>
import { createProject, deleteProject, getProjects, updateProject } from '@/api/projects';
import { onMounted, reactive, ref } from 'vue';
import ProjectsTable from './ProjectsTable.vue';
import ProjectForm from './ProjectForm.vue';
import ProjectView from './ProjectView.vue';

import {
  MagnifyingGlassIcon,
  PlusIcon,
  TrashIcon,
  XMarkIcon
} from '@heroicons/vue/24/outline';

let searchTimeout = null;

const projects = ref([]);
const isLoading = ref(false);
const isSubmitting = ref(false);
const isDeleting = ref(false);

const isFormModalOpen = ref(false);
const isViewModalOpen = ref(false);
const isDeleteModalOpen = ref(false);

const isEditing = ref(false);
const currentProjectId = ref(null);
const selectedProject = ref(null);
const projectToDelete = ref(null);

const feedbackMessage = ref('');
const feedbackClass = ref('');
const searchQuery = ref('');

const form = ref({
    project_name: '',
    client_name: '',
    status: 'Planning',
    priority: 'Medium',
    start_date: '',
    due_date: ''
});

const onCloseForm = () => {
  isFormModalOpen.value = false;
  form.value = {
    project_name: '',
    client_name: '',
    status: 'Planning'
  };
}

const pagination = reactive({
    currentPage: 1,
    lastPage: 1,
    total: 0,
    from: 0,
    to: 0,
    prevPageUrl: null,
    nextPageUrl: null
});

const submitForm = async () => {
    isSubmitting.value = true;
    try {
        if (isEditing.value) {
            await updateProject(currentProjectId.value, form.value);
            showFeedback('Project successfully updated.', 'success');
            form.value = {
                project_name: '',
                client_name: '',
                status: 'Planning',
                priority: 'Medium',
                start_date: '',
                due_date: ''
            }
        } else {
            await createProject(form.value);
            showFeedback('Project successfully created.', 'success');
            form.value = {
                project_name: '',
                client_name: '',
                status: 'Planning',
                priority: 'Medium',
                start_date: '',
                due_date: ''
            }
        }
        isFormModalOpen.value = false;
        onInit();
    } catch (error) {
        if (error.status == 422) {
          showFeedback(error.response.data.message, 'error');
        } else {
          showFeedback('Error saving project data. Please check fields.', 'error');
        }
        isFormModalOpen.value = false;
    } finally {
        isSubmitting.value = false;
    }
};

const openCreateModal = () => {
    isEditing.value = false;
    currentProjectId.value = null;
    form.value.name = '';
    form.value.client = '';
    form.value.status = 'Planning';
    form.value.priority = 'Medium';
    form.value.start_date = '';
    form.value.due_date = '';
    isFormModalOpen.value = true;
};

const openEditModal = (project) => {
    isEditing.value = true;
    currentProjectId.value = project.id;
    form.value.project_name = project.project_name;
    form.value.client_name = project.client_name;
    form.value.status = project.status;
    form.value.priority = project.priority;
    form.value.start_date = project.start_date;
    form.value.due_date = project.due_date;
    isFormModalOpen.value = true;
};

const openViewModal = (project) => {
    selectedProject.value = project;
    isViewModalOpen.value = true;
};

const confirmDelete = (project) => {
    projectToDelete.value = project;
    isDeleteModalOpen.value = true;
};

const showFeedback = (message, type) => {
    feedbackMessage.value = message;
    feedbackClass.value = type === 'success'
        ? 'bg-green-50 border-green-200 text-green-700'
        : 'bg-red-50 border-red-200 text-red-700';
    setTimeout(() => { feedbackMessage.value = ''; }, 4000);
};

// Debounce search input so it doesn't query the API on every single keystroke instantly
const handleSearchInput = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        fetchProjects(1, searchQuery.value);
    }, 400); // Wait 400ms after typing stops before triggering request
};

const executeDelete = async () => {
    if (!projectToDelete.value) return;
    isDeleting.value = true;
    try {
        await deleteProject(projectToDelete.value.id);
        showFeedback('Project successfully deleted.', 'success');
        isDeleteModalOpen.value = false;
        projectToDelete.value = null;
        onInit();
    } catch (error) {
      console.log(error);
        showFeedback('Failed to delete project.', 'error');
    } finally {
        isDeleting.value = false;
    }
};

onMounted(() => {
  onInit()
})

const onInit = async () => {
  fetchProjects();
}

// const fetchProjects = async () => {
// let { data } = await getProjects();

// projects.value = data;
// }

const fetchProjects = async (page = 1, search = '') => {
    isLoading.value = true;
    try {
        const response = await getProjects({
            params: {
                page: page,
                search: search
            }
        });

        console.log(response)
        if (response.data && response.pagination) {
            projects.value = response.data;
            pagination.currentPage = response.pagination.current_page;
            pagination.lastPage = response.pagination.last_page;
            pagination.total = response.pagination.total;
            pagination.from = response.pagination.from;
            pagination.to = response.pagination.to;
            pagination.prevPageUrl = response.data.links?.prev;
            pagination.nextPageUrl = response.data.links?.next;
        } else if (Array.isArray(response.data)) {
            projects.value = response.data;
            pagination.total = response.data.length;
            pagination.from = response.data.length ? 1 : 0;
            pagination.to = response.data.length;
            pagination.currentPage = 1;
            pagination.lastPage = 1;
        } else {
            projects.value = response.data || [];
            pagination.total = projects.value.length;
            pagination.from = projects.value.length ? 1 : 0;
            pagination.to = projects.value.length;
        }
    } catch (error) {
      console.log(error);
        showFeedback('Failed to load projects from server.', 'error');
    } finally {
        isLoading.value = false;
    }
};
</script>