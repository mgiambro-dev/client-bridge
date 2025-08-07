<template>
  <div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Projects</h1>

    <div v-if="user?.role === 'client'">
      <p>Your client dashboard</p>
    </div>

    <div v-else-if="user?.role === 'freelancer'">
      <p>Your freelancer dashboard</p>
    </div>

    <router-link
      to="/projects/create"
      class="inline-block mb-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
    >
      + New Project
    </router-link>

    <div v-if="loading">Loading...</div>
    <div v-else-if="projects.length === 0">No projects yet.</div>

    <ul v-else>
      <li
        v-for="project in projects"
        :key="project.id"
        class="mb-2 border p-4 rounded shadow-sm"
      >
        <h2 class="font-semibold">{{ project.name }}</h2>
        <p>Status: {{ project.status }}</p>
      </li>
    </ul>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import api from "../api/axios";

const projects = ref([]);
const loading = ref(true);
const user = ref(null);

// Abstracted fetch functions
const fetchUser = async () => {
  try {
    const res = await api.get("/user");
    console.log(res);
    user.value = res.data;
  } catch (err) {
    console.error("Failed to load user:", err);
    alert("Failed to load user.");
  }
};

const fetchProjects = async () => {
  try {
    const res = await api.get("/projects");
    projects.value = res.data.data || res.data; // depends on API shape
  } catch (err) {
    console.error("Failed to load projects:", err);
    alert("Failed to load projects.");
  }
};

onMounted(async () => {
  loading.value = true;
  await Promise.all([fetchUser(), fetchProjects()]);
  loading.value = false;
});
</script>
