<template>
  <div class="p-6 max-w-2xl mx-auto">
    <div v-if="loading" class="text-gray-500">Loading project...</div>

    <div v-else>
      <h1 class="text-3xl font-bold mb-4">{{ project.name }}</h1>
      <p class="text-gray-700 mb-2">
        <strong>Client:</strong> {{ project.client?.name || project.client?.email }}
      </p>
      <p class="text-gray-700 mb-2">
        <strong>Status:</strong> <span class="capitalize">{{ project.status }}</span>
      </p>
      <p class="text-gray-700 mb-6">
        <strong>Description:</strong> {{ project.description || 'No description provided' }}
      </p>

      <!-- Only freelancers can edit/delete -->
      <div v-if="user?.role === 'freelancer'" class="flex gap-2 mb-6">
        <router-link
          :to="`/projects/${project.id}/edit`"
          class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600"
        >
          ✏️ Edit
        </router-link>
        <button
          @click="deleteProject"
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
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '../api/axios'

const route = useRoute()
const router = useRouter()
const project = ref({})
const loading = ref(true)
const user = ref(null)

onMounted(async () => {
  user.value = JSON.parse(localStorage.getItem('user'))

  try {
    const res = await api.get(`/projects/${route.params.id}`)
    project.value = res.data
  } catch (err) {
    console.error(err)
  } finally {
    loading.value = false
  }
})

async function deleteProject() {
  if (!confirm("Are you sure you want to delete this project?")) return
  try {
    await api.delete(`/projects/${route.params.id}`)
    alert("Project deleted successfully.")
    router.push("/projects")
  } catch (err) {
    console.error(err)
    alert("Failed to delete project.")
  }
}
</script>
