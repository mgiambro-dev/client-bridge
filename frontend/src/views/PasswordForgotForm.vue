<template>
  <div class="p-6 max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-4">Forgot Password</h1>

    <form @submit.prevent="sendResetLink" class="space-y-4">
      <div>
        <label>Email</label>
        <input
          v-model="email"
          type="email"
          class="w-full border rounded px-3 py-2"
        />
        <p v-if="store.errors.email" class="text-sm text-red-600">
          {{ store.errors.email[0] }}
        </p>
      </div>

      <button
        class="bg-blue-600 text-white px-4 py-2 rounded"
        :disabled="store.loading"
      >
        <span v-if="store.loading">Sending...</span>
        <span v-else>Send Link</span>
      </button>
    </form>

    <p v-if="store.success" class="mt-4 text-green-600">{{ store.success }}</p>
    <p v-if="store.error" class="mt-4 text-red-600">{{ store.error }}</p>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { usePasswordResetStore } from "../stores/passwordReset";

const store = usePasswordResetStore();
const email = ref("");

async function sendResetLink() {
  await store.sendResetLink(email.value);
}
</script>
