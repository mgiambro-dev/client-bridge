<template>
  <div class="p-6 max-w-xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Edit Project</h1>

    <form @submit.prevent="handleUpdate">
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Project Name</label>
        <input
          v-model="form.name"
          type="text"
          class="w-full border rounded px-3 py-2"
          required
        />
        <p v-if="projectsStore.errors.name" class="text-red-500 text-sm">
          {{ projectsStore.errors.name[0] }}
        </p>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Description</label>
        <textarea
          v-model="form.description"
          class="w-full border rounded px-3 py-2"
          rows="4"
        ></textarea>
        <p v-if="projectsStore.errors.description" class="text-red-500 text-sm">
          {{ projectsStore.errors.description[0] }}
        </p>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Status</label>
        <select v-model="form.status" class="w-full border rounded px-3 py-2">
          <option value="draft">Draft</option>
          <option value="in_progress">Active</option>
          <option value="completed">Completed</option>
        </select>
        <p v-if="projectsStore.errors.status" class="text-red-500 text-sm">
          {{ projectsStore.errors.status[0] }}
        </p>
      </div>

      <button
        type="submit"
        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
        :disabled="projectsStore.loading"
      >
        {{ projectsStore.loading ? "Saving..." : "Save Changes" }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { reactive, onMounted, watch, ref } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useProjectsStore } from "../stores/projects";

const route = useRoute();
const router = useRouter();
const projectsStore = useProjectsStore();
const errors = ref({});
const error = ref("");

const form = reactive({
  name: "",
  description: "",
  status: "draft",
});

onMounted(async () => {
  await projectsStore.fetchProject(route.params.id);
  if (projectsStore.currentProject) {
    form.name = projectsStore.currentProject.name;
    form.description = projectsStore.currentProject.description;
    form.status = projectsStore.currentProject.status;
  }
});

// Keep errors in sync with store
watch(
  () => projectsStore.errors,
  (newErrors) => {
    errors.value = newErrors;
  }
);
watch(
  () => projectsStore.error,
  (newError) => {
    error.value = newError;
  }
);

async function handleUpdate() {
  error.value = "";
  errors.value = {};

  await projectsStore.updateProject(route.params.id, form);

  if (!projectsStore.error && Object.keys(projectsStore.errors).length === 0) {
    router.push(`/projects/${route.params.id}`);
  }
}
</script>
