<template>
  <div class="p-6 max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-4">Forgot Password</h1>
    <form @submit.prevent="sendResetLink">
      <div class="mb-4">
        <label>Email</label>
        <input v-model="email" type="email" class="w-full border rounded px-3 py-2" />
      </div>
      <button class="bg-blue-600 text-white px-4 py-2 rounded">Send Link</button>
    </form>
    <p v-if="message" class="mt-4 text-green-600">{{ message }}</p>
  </div>
</template>

<script setup>
import { ref } from "vue";
import api from "../api/axios";

const email = ref("");
const message = ref("");

async function sendResetLink() {
  try {
    await api.post("/forgot-password", { email: email.value });
    message.value = "Password reset link sent to your email.";
  } catch (err) {
    console.error(err);
    message.value = "Error sending link.";
  }
}
</script>
