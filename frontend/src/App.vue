<template>
  <div class="min-h-screen flex flex-col">
    <!-- Navbar -->
    <header class="bg-white border-b shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
          <!-- Logo -->
          <router-link to="/" class="text-xl font-bold text-blue-600 hover:text-blue-700">
            Client Bridge
          </router-link>

          <!-- Navigation Links -->
          <nav class="flex items-center space-x-4">
            <router-link
              v-if="isAuthenticated"
              to="/dashboard"
              class="text-gray-700 hover:text-blue-600"
            >
              Dashboard
            </router-link>
            <router-link
              v-if="isAuthenticated"
              to="/projects"
              class="text-gray-700 hover:text-blue-600"
            >
              Projects
            </router-link>

            <!-- Auth Buttons -->
            <div v-if="!isAuthenticated" class="flex items-center space-x-4">
              <router-link
                to="/login"
                class="text-gray-700 hover:text-blue-600"
              >
                Login
              </router-link>
              <router-link
                to="/register"
                class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700"
              >
                Register
              </router-link>
            </div>

            <!-- Logout -->
            <button
              v-if="isAuthenticated"
              @click="logout"
              class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600"
            >
              Logout
            </button>
          </nav>
        </div>
      </div>
    </header>

    <!-- Main content -->
    <main class="flex-1 bg-gray-50">
      <router-view />
    </main>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import api from './api/axios'

const router = useRouter()
const token = ref(localStorage.getItem('token'))

const isAuthenticated = computed(() => !!token.value)

async function logout() {
  try {
    await api.post('/logout', {}, {
      headers: { Authorization: `Bearer ${token.value}` }
    })
  } catch (e) {
    console.error(e)
  }
  localStorage.removeItem('token')
  localStorage.removeItem('user')
  token.value = null
  router.push('/login')
}
</script>
