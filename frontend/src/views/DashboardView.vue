<template>
  <div class="p-6">
    <h1 class="text-3xl font-bold mb-6">Dashboard</h1>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
      <div class="bg-white shadow rounded-lg p-4">
        <p class="text-gray-500">Total Projects</p>
        <p class="text-2xl font-semibold">{{ stats.total }}</p>
      </div>
      <div class="bg-white shadow rounded-lg p-4">
        <p class="text-gray-500">Active Projects</p>
        <p class="text-2xl font-semibold">{{ stats.active }}</p>
      </div>
      <div class="bg-white shadow rounded-lg p-4">
        <p class="text-gray-500">Completed Projects</p>
        <p class="text-2xl font-semibold">{{ stats.completed }}</p>
      </div>
    </div>

    <router-link
      to="/projects"
      class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
    >
      View All Projects →
    </router-link>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../api/axios'

const stats = ref({
  total: 0,
  active: 0,
  completed: 0,
})

onMounted(async () => {
  try {
    const res = await api.get('/projects')
    const projects = res.data.data || res.data

    stats.value.total = projects.length
    stats.value.active = projects.filter(p => p.status === 'active').length
    stats.value.completed = projects.filter(p => p.status === 'completed').length
  } catch (err) {
    console.error(err)
  }
})
</script>
