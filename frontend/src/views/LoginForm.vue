<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 px-4">
    <div class="max-w-md w-full bg-white rounded-lg shadow p-8">
      <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Sign in to your account</h2>

      <form @submit.prevent="handleLogin" class="space-y-4">
        <!-- Email -->
        <div>
          <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
          <input
            v-model="email"
            id="email"
            type="email"
            required
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                   placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          />
          <p v-if="errors && errors.email" class="mt-1 text-sm text-red-600">{{ errors.email[0] }}</p>
        </div>

        <!-- Password -->
        <div>
          <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
          <input
            v-model="password"
            id="password"
            type="password"
            required
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                   placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          />
          <p v-if="errors && errors.password" class="mt-1 text-sm text-red-600">{{ errors.password[0] }}</p>
        </div>

        <!-- Error -->
        <p v-if="error" class="text-sm text-red-600 text-center">{{ error }}</p>

        <!-- Submit -->
        <div>
          <button
            type="submit"
            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm
                   text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2
                   focus:ring-offset-2 focus:ring-blue-500"
          >
            Sign In
          </button>
        </div>
      </form>

      <!-- Links -->
      <div class="mt-6 flex justify-between text-sm">
        <router-link to="/register" class="text-blue-600 hover:text-blue-500">Create account</router-link>
        <router-link to="/forgot-password" class="text-blue-600 hover:text-blue-500">Forgot password?</router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const authStore = useAuthStore()

const email = ref('')
const password = ref('')

// Bind errors and error from the store
const errors = ref({})
const error = ref('')

// Watch authStore errors and error, sync them locally for template use
watch(() => authStore.errors, (newErrors) => {
  errors.value = newErrors
})
watch(() => authStore.error, (newError) => {
  error.value = newError
})

async function handleLogin() {
  const success = await authStore.login({
    email: email.value,
    password: password.value
  })

  if (success) {
    router.push('/dashboard')
  }
  // else — store already has error messages, so the template shows them
}

</script>
