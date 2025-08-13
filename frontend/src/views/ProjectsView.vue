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

    <div v-if="projectsStore.loading" class="text-gray-500">Loading...</div>
    <div v-else>
      <div class="max-h-96 overflow-y-auto border rounded-lg shadow">
        <table class="min-w-full bg-white">
          <thead class="bg-gray-100  sticky top-0 z-10">
            <tr class="text-left">
              <th class="px-4 py-2">Name</th>
              <th class="px-4 py-2">Client</th>
              <th class="px-4 py-2">Status</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="project in projectsStore.projects"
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
  </div>
</template>


<script setup>
import { onMounted } from 'vue'
import { useProjectsStore } from '../stores/projects'

const projectsStore = useProjectsStore()

onMounted(() => {
  projectsStore.fetchProjects()
})
</script>
