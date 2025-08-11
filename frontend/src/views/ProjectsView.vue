<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold">Projects</h1>
      <router-link
        to="/projects/create"
        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
      >
        + New Project
      </router-link>
    </div>

    <div v-if="loading" class="text-gray-500">Loading...</div>
    <div v-else>
      <table class="min-w-full bg-white shadow rounded-lg">
        <thead>
          <tr class="bg-gray-100 text-left">
            <th class="px-4 py-2">Name</th>
            <th class="px-4 py-2">Client</th>
            <th class="px-4 py-2">Status</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="project in projects"
            :key="project.id"
            class="border-t hover:bg-gray-50"
          >
            <td class="px-4 py-2">
              <router-link
                :to="`/projects/${project.id}`"
                class="text-blue-600 hover:underline"
              >
                {{ project.name }}
              </router-link>
            </td>
            <td class="px-4 py-2">
              {{ project.client?.name || project.client?.email }}
            </td>
            <td class="px-4 py-2 capitalize">{{ project.status }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import api from "../api/axios";

const projects = ref([]);
const loading = ref(true);

onMounted(async () => {
  try {
    const res = await api.get("/projects");
    projects.value = res.data.data || res.data;
  } catch (err) {
    console.error(err);
  } finally {
    loading.value = false;
  }
});
</script>
