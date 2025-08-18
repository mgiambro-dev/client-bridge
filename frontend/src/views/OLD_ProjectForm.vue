<template>
  <div class="p-6 max-w-xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Create New Project</h1>

    <form @submit.prevent="handleCreate">
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1" for="name"
          >Project Name</label
        >
        <input
          v-model="form.name"
          id="name"
          type="text"
          class="w-full border rounded px-3 py-2"
        />
        <p v-if="fieldErrors.name" class="text-red-500 text-sm mt-1">
          {{ fieldErrors.name[0] }}
        </p>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium mb-1" for="description"
          >Description</label
        >
        <textarea
          v-model="form.description"
          id="description"
          class="w-full border rounded px-3 py-2"
          rows="4"
          :class="fieldErrors.description ? 'border-red-500' : ''"
        ></textarea>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Client</label>
        <select
          v-model="form.client_id"
          class="w-full border rounded px-3 py-2"
        >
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
        <select
          v-model="form.freelancer_id"
          class="w-full border rounded px-3 py-2"
        >
          <option disabled value="">Select a freelancer</option>
          <option
            v-for="freelancer in freelancers"
            :key="freelancer.id"
            :value="freelancer.id"
          >
            {{ freelancer.name || freelancer.email }}
          </option>
        </select>
        <p v-if="fieldErrors.freelancer_id" class="text-red-500 text-sm mt-1">
          {{ fieldErrors.freelancer_id[0] }}
        </p>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Status</label>
        <select v-model="form.status" class="w-full border rounded px-3 py-2">
          <option value="unpaid">Draft</option>
          <option value="paid">Active</option>
          <option value="overdue">Completed</option>
        </select>
      </div>

      <button
        type="submit"
        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
      >
        Create Project
      </button>
    </form>

    <p v-if="message" class="mt-4 text-green-600">{{ message }}</p>
    <p v-if="error" class="mt-4 text-red-600">{{ error }}</p>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import api from "../api/axios";
import { useRouter } from "vue-router";
import { useProjectsStore } from "../stores/projects";
import { useAuthStore } from "../stores/auth";

const router = useRouter();
const projectsStore = useProjectsStore();
const authStore = useAuthStore();

const form = ref({
  name: "",
  description: "",
  status: "draft",
  client_id: null,
  freelancer_id: null,
});

const clients = ref([]);
const freelancers = ref([]);

async function handleCreate() {
  await projectsStore.createProject(form.value);

  // Redirect if successful (no errors)
  if (!projectsStore.error && Object.keys(projectsStore.errors).length === 0) {
    router.push("/projects");
  }
}

onMounted(async () => {
  try {
    const requests = [];

    if (authStore.user?.role !== "client") {
      requests.push(api.get("/clients"));
    } else {
      clients.value = [authStore.user];
    }

    if (authStore.user?.role !== "freelancer") {
      requests.push(api.get("/freelancers"));
    } else {
      freelancers.value = [authStore.user];
    }

    const results = await Promise.all(requests);
    let resIndex = 0;
    if (authStore.user?.role !== "client") {
      clients.value = results[resIndex++].data;
    }
    if (authStore.user?.role !== "freelancer") {
      freelancers.value = results[resIndex]?.data || [];
    }
  } catch (err) {
    console.error("Failed to load clients/freelancers", err);
  }

  // Pre-fill IDs
  if (authStore.user?.role === "freelancer") {
    form.value.freelancer_id = authStore.user.id;
  }
  if (authStore.user?.role === "client") {
    form.value.client_id = authStore.user.id;
  }
});
</script>

