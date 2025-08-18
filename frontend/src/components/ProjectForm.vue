<template>
  <div class="max-w-lg mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-xl font-bold mb-4">
      {{ isView ? "View Project" : isEdit ? "Edit Project" : "Create Project" }}
    </h1>

    <form @submit.prevent="handleSubmit" class="space-y-4">
      <!-- Project Name -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Project Name</label>
        <input
          v-model="form.name"
          type="text"
          :disabled="isView || !canEditName"
          class="w-full border rounded px-3 py-2"
        />
        <p v-if="fieldErrors?.name" class="text-red-600 text-sm mt-1">
          {{ fieldErrors.name[0] }}
        </p>
      </div>

      <!-- Client -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Client</label>
        <select
          v-model="form.client_id"
          :disabled="isView || userRole === 'client'"
          class="w-full border rounded px-3 py-2"
        >
          <option disabled value="">Select a client</option>
          <option v-for="c in clients" :key="c.id" :value="c.id">
            {{ c.name || c.email }}
          </option>
        </select>
        <p v-if="fieldErrors?.client_id" class="text-red-600 text-sm mt-1">
          {{ fieldErrors.client_id[0] }}
        </p>
      </div>

      <!-- Freelancer -->
      <div v-if="userRole === 'admin'" class="mb-4">
        <label class="block text-sm font-medium mb-1">Freelancer</label>
        <select
          v-model="form.freelancer_id"
          :disabled="isView"
          class="w-full border rounded px-3 py-2"
        >
          <option disabled value="">Select a freelancer</option>
          <option v-for="f in freelancers" :key="f.id" :value="f.id">
            {{ f.name || f.email }}
          </option>
        </select>
        <p v-if="fieldErrors?.freelancer_id" class="text-red-600 text-sm mt-1">
          {{ fieldErrors.freelancer_id[0] }}
        </p>
      </div>

      <!-- Status -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Status</label>
        <select
          v-model="form.status"
          :disabled="isView || !canEditStatus"
          class="w-full border rounded px-3 py-2"
        >
          <option value="draft">Draft</option>
          <option value="in_progress">Active</option>
          <option value="completed">Completed</option>
        </select>
        <p v-if="fieldErrors?.status" class="text-red-600 text-sm mt-1">
          {{ fieldErrors.status[0] }}
        </p>
      </div>

      <!-- Description -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Description</label>
        <textarea
          v-model="form.description"
          :disabled="isView || !canEditDescription"
          class="w-full border rounded px-3 py-2"
          rows="4"
        ></textarea>
        <p v-if="fieldErrors?.description" class="text-red-600 text-sm mt-1">
          {{ fieldErrors.description[0] }}
        </p>
      </div>

      <!-- Submit Button -->
      <button
        v-if="!isView"
        type="submit"
        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
      >
        {{ isEdit ? "Update Project" : "Create Project" }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { reactive, computed, watch } from "vue";
import { useAuthStore } from "../stores/auth";

const authStore = useAuthStore();

const props = defineProps({
  mode: { type: String, default: "create" },
  project: { type: Object, default: null },
  clients: { type: Array, default: () => [] },
  freelancers: { type: Array, default: () => [] },
  fieldErrors: { type: Object, default: () => ({}) },
});

const emit = defineEmits(["create-project", "update-project"]);

const isEdit = computed(() => props.mode === "edit");
const isView = computed(() => props.mode === "view");
const userRole = computed(() => authStore.user?.role || "");

const form = reactive({
  name: "",
  client_id: "",
  freelancer_id: "",
  description: "",
  status: "draft", // default
});

// Auto-select logged-in client if user is a client
if (userRole.value === "client" && !isEdit.value) {
  form.client_id = authStore.user?.id || "";
}

// Watch for project updates (edit/view mode)
watch(
  () => props.project,
  (proj) => {
    if (!proj) return;
    form.name = proj.name;
    form.client_id = proj.client_id;
    form.freelancer_id = proj.freelancer_id;
    form.status = proj.status;
    form.description = proj.description;
  },
  { immediate: true }
);

// Permissions
const canEditName = computed(() => {
  if (userRole.value === "admin") return true;
  if (userRole.value === "client" && !isEdit.value) return true; // allow clients in create mode
  if (
    userRole.value === "client" &&
    props.project?.client_id === authStore.user?.id
  )
    return true; // edit own project
  return false;
});

const canEditDescription = computed(() => {
  if (userRole.value === "admin") return true;
  if (userRole.value === "client" && !isEdit.value) return true; // create mode
  if (
    userRole.value === "client" &&
    props.project?.client_id === authStore.user?.id
  )
    return true;
  if (
    userRole.value === "freelancer" &&
    props.project?.freelancer_id === authStore.user?.id
  )
    return true;
  return false;
});

const canEditStatus = computed(() => {
  if (userRole.value === "admin") return true;
  if (userRole.value === "client" && !isEdit.value) return true; // allow clients in create mode
  if (
    userRole.value === "client" &&
    props.project?.client_id === authStore.user?.id
  )
    return true; // edit own project
  return false;
});

function handleSubmit() {
  const payload = { ...form };

  // For clients, remove freelancer_id so backend can auto-assign
  if (userRole.value === "client") {
    delete payload.freelancer_id;
  }

  emit(isEdit.value ? "update-project" : "create-project", payload);
}
</script>
