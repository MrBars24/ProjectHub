<template>
<div v-if="modelValue" class="space-y-4 text-sm">
  <div>
    <span class="font-medium text-gray-500 block">Project Name</span>
    <span class="text-gray-900 text-base font-semibold">{{ modelValue.project_name }}</span>
  </div>
  <div>
    <span class="font-medium text-gray-500 block">Client</span>
    <span class="text-gray-900">{{ modelValue.client_name }}</span>
  </div>
  <div>
    <span class="font-medium text-gray-500 block">Status</span>
    <span :class="statusClasses(modelValue.status)" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-1">
      {{ modelValue.status }}
    </span>
  </div>
</div>
</template>

<script setup>
const props = defineProps({
  modelValue: {
    type: Object,
    default: () => ({})
  }
});

const statusClasses = (status) => {
  switch (status) {
      case 'In Progress': return 'bg-blue-100 text-blue-800';
      case 'Planning': return 'bg-yellow-100 text-yellow-800';
      case 'On Hold': return 'bg-gray-100 text-gray-800';
      default: return 'bg-gray-100 text-gray-800';
  }
};


</script>

<style lang="scss" scoped>

</style>