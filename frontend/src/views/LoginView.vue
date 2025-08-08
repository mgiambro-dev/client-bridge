<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="w-full max-w-md bg-white p-8 rounded shadow">
      <h1 class="text-xl font-bold mb-4">Login</h1>

      <form @submit.prevent="login">
        <div class="mb-4">
          <label class="block text-sm font-medium mb-1" for="email">Email</label>
          <input v-model="email" id="email" type="email" class="w-full border rounded px-3 py-2" required />
        </div>

        <div class="mb-6">
          <label class="block text-sm font-medium mb-1" for="password">Password</label>
          <input v-model="password" id="password" type="password" class="w-full border rounded px-3 py-2" required />
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
          Login
        </button>
      </form>

      <p v-if="error" class="text-red-600 text-sm mt-4">{{ error }}</p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import api from '../api/axios'
import { useRouter } from 'vue-router'

const router = useRouter()
const email = ref('')
const password = ref('')
const error = ref('')

async function login() {
  error.value = ''
  try {
    const res = await api.post('/login', {
      email: email.value,
      password: password.value,
    })

    const token = res.data.access_token
    localStorage.setItem('token', token)

    // Set token for future requests
    api.defaults.headers.common['Authorization'] = `Bearer ${token}`

    // Get user info
    const userRes = await api.get('/user')
    localStorage.setItem('user', JSON.stringify(userRes.data))

    router.push('/dashboard')
  } catch (err) {
    console.error(err)
    error.value = 'Invalid credentials. Please try again.'
  }
}
</script>
