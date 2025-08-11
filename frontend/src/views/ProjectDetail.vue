<template>
  <div class="p-6 max-w-2xl mx-auto">
    <div v-if="projectsStore.loading" class="text-gray-500">Loading project...</div>

    <div v-else-if="projectsStore.currentProject">
      <h1 class="text-3xl font-bold mb-4">{{ projectsStore.currentProject.name }}</h1>
      <p class="text-gray-700 mb-2">
        <strong>Client:</strong>
        {{ projectsStore.currentProject.client?.name || projectsStore.currentProject.client?.email }}
      </p>
      <p class="text-gray-700 mb-2">
        <strong>Status:</strong>
        <span class="capitalize">{{ projectsStore.currentProject.status }}</span>
      </p>
      <p class="text-gray-700 mb-6">
        <strong>Description:</strong>
        {{ projectsStore.currentProject.description || 'No description provided' }}
      </p>

      <div v-if="authStore.user?.role === 'freelancer'" class="flex gap-2 mb-6">
        <router-link
          :to="`/projects/${projectsStore.currentProject.id}/edit`"
          class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600"
        >
          ✏️ Edit
        </router-link>
        <button
          @click="handleDelete"
          class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700"
        >
          🗑 Delete
        </button>
      </div>

      <router-link
        to="/projects"
        class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700"
      >
        ← Back to Projects
      </router-link>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useProjectsStore } from '../stores/projects'
import { useAuthStore } from '../stores/auth'

const route = useRoute()
const router = useRouter()
const projectsStore = useProjectsStore()
const authStore = useAuthStore()

onMounted(() => {
  projectsStore.fetchProject(route.params.id)
})

async function handleDelete() {
  if (!confirm('Are you sure you want to delete this project?')) return

  await projectsStore.deleteProject(route.params.id)
  if (!projectsStore.error) {
    alert('Project deleted successfully.')
    router.push('/projects')
  } else {
    alert(projectsStore.error)
  }
}
</script>
