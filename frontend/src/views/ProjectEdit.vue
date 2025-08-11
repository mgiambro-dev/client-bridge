<template>
  <div class="p-6 max-w-xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Edit Project</h1>

    <form @submit.prevent="updateProject">
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Project Name</label>
        <input
          v-model="form.name"
          type="text"
          class="w-full border rounded px-3 py-2"
          required
        />
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Description</label>
        <textarea
          v-model="form.description"
          class="w-full border rounded px-3 py-2"
          rows="4"
        ></textarea>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Status</label>
        <select v-model="form.status" class="w-full border rounded px-3 py-2">
          <option value="draft">Draft</option>
          <option value="active">Active</option>
          <option value="completed">Completed</option>
        </select>
      </div>

      <button
        type="submit"
        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
      >
        Save Changes
      </button>
    </form>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '../api/axios'

const route = useRoute()
const router = useRouter()
const form = ref({
  name: '',
  description: '',
  status: 'draft'
})

onMounted(async () => {
  try {
    const res = await api.get(`/projects/${route.params.id}`)
    form.value = {
      name: res.data.name,
      description: res.data.description,
      status: res.data.status
    }
  } catch (err) {
    console.error(err)
  }
})

async function updateProject() {
  try {
    await api.put(`/projects/${route.params.id}`, form.value)
    alert('Project updated!')
    router.push(`/projects/${route.params.id}`)
  } catch (err) {
    console.error(err)
    alert('Failed to update project.')
  }
}
</script>
