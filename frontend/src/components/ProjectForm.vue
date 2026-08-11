<template>
  <form @submit.prevent="submitForm" class="space-y-4">
    <div>
      <label class="block text-sm font-medium text-gray-700">Project Name</label>
      <input v-model="props.modelValue.project_name" type="text" class="mt-1 block w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none" />
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Client Name</label>
      <input v-model="props.modelValue.client_name" type="text" class="mt-1 block w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none" />
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Status</label>
      <select v-model="props.modelValue.status" class="mt-1 block w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none">
        <option value="Planning">Planning</option>
        <option value="In Progress">In Progress</option>
        <option value="On Hold">On Hold</option>
        <option value="Completed">Completed</option>
      </select>
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Priority</label>
      <select v-model="props.modelValue.priority" class="mt-1 block w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none">
        <option value="Low">Low</option>
        <option value="Medium">Medium</option>
        <option value="High">High</option>
      </select>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Start Date</label>
        <input v-model="props.modelValue.start_date" type="date" class="mt-1 block w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none" />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Due Date</label>
        <input v-model="props.modelValue.due_date" type="date" class="mt-1 block w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none" />
      </div>
    </div>
    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
      <button type="button" @click="onClose" class="px-4 py-2 border border-gray-200 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</button>
      <button type="submit" :disabled="props.isSubmitting" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 disabled:opacity-50">
        {{ props.isSubmitting ? 'Saving...' : 'Save Project' }}
      </button>
    </div>
  </form>
</template>

<script setup>
const emit = defineEmits(["submit", "close"]);

const props = defineProps({
  isSubmitting: {
    type: Boolean,
    default: false,
  },
  modelValue: {
    type: Object,
    default: () => ({})
  }
});

const onClose = () => {
  emit("close");
}

const submitForm = () => {
  emit("submit", props.modelValue);
}
</script>

<style lang="scss" scoped>

</style>