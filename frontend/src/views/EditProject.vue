<template>
  <form @submit.prevent="handleSubmit">
    <div class="mb-4">
      <label class="block text-sm font-medium mb-1" for="name">Project Name</label>
      <input
        v-model="localProject.name"
        id="name"
        type="text"
        class="w-full border rounded px-3 py-2"
      />
      <p v-if="fieldErrors.name" class="text-red-500 text-sm mt-1">
        {{ fieldErrors.name[0] }}
      </p>
    </div>

    <div class="mb-4">
      <label class="block text-sm font-medium mb-1" for="description">Description</label>
      <textarea
        v-model="localProject.description"
        id="description"
        class="w-full border rounded px-3 py-2"
        rows="4"
        :class="fieldErrors.description ? 'border-red-500' : ''"
      ></textarea>
    </div>

    <div class="mb-4">
      <label class="block text-sm font-medium mb-1">Client</label>
      <select v-model="localProject.client_id" class="w-full border rounded px-3 py-2">
        <option disabled value="">Select a client</option>
        <option v-for="client in clients" :key="client.id" :value="client.id">
          {{ client.name || client.email }}
        </option>
      </select>
      <p v-if="fieldErrors.client_id" class="text-red-500 text-sm mt-1">
        {{ fieldErrors.client_id[0] }}
      </p>
    </div>

    <div class="mb-4">
      <label class="block text-sm font-medium mb-1">Freelancer</label>
      <select v-model="localProject.freelancer_id" class="w-full border rounded px-3 py-2">
        <option disabled value="">Select a freelancer</option>
        <option v-for="freelancer in freelancers" :key="freelancer.id" :value="freelancer.id">
          {{ freelancer.name || freelancer.email }}
        </option>
      </select>
      <p v-if="fieldErrors.freelancer_id" class="text-red-500 text-sm mt-1">
        {{ fieldErrors.freelancer_id[0] }}
      </p>
    </div>

    <div class="mb-4">
      <label class="block text-sm font-medium mb-1">Status</label>
      <select v-model="localProject.status" class="w-full border rounded px-3 py-2">
        <option value="draft">Draft</option>
        <option value="active">Active</option>
        <option value="completed">Completed</option>
      </select>
    </div>

    <button
      type="submit"
      class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
    >
      {{ mode === 'create' ? 'Create Project' : 'Update Project' }}
    </button>
  </form>
</template>

<script setup>
import { ref, watch } from "vue";

const props = defineProps({
  mode: { type: String, required: true }, // 'create' | 'edit'
  project: { type: Object, default: () => ({}) },
  clients: { type: Array, default: () => [] },
  freelancers: { type: Array, default: () => [] },
  fieldErrors: { type: Object, default: () => ({}) },
});

const emit = defineEmits(["create-project", "update-project"]);

const localProject = ref({ ...props.project });

watch(
  () => props.project,
  (newVal) => {
    localProject.value = { ...newVal };
  },
  { deep: true }
);

function handleSubmit() {
  if (props.mode === "create") {
    emit("create-project", localProject.value);
  } else {
    emit("update-project", localProject.value);
  }
}
</script>
