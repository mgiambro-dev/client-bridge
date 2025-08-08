<template>
  <div class="p-6 max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-4">Reset Password</h1>
    <form @submit.prevent="resetPassword">
      <div class="mb-4">
        <label>New Password</label>
        <input v-model="password" type="password" class="w-full border rounded px-3 py-2" />
      </div>
      <div class="mb-4">
        <label>Confirm Password</label>
        <input v-model="password_confirmation" type="password" class="w-full border rounded px-3 py-2" />
      </div>
      <button class="bg-blue-600 text-white px-4 py-2 rounded">Reset</button>
    </form>
    <p v-if="message" class="mt-4 text-green-600">{{ message }}</p>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import api from "../api/axios";

const route = useRoute();
const router = useRouter();

const token = ref("");
const email = ref("");
const password = ref("");
const password_confirmation = ref("");
const message = ref("");

onMounted(() => {
  token.value = route.query.token || "";
  email.value = route.query.email || "";
});

async function resetPassword() {
  try {
    await api.post("/reset-password", {
      token: token.value,
      email: email.value,
      password: password.value,
      password_confirmation: password_confirmation.value,
    });
    message.value = "Password reset successful! You can now log in.";
    setTimeout(() => router.push("/login"), 2000);
  } catch (err) {
    console.error(err);
    message.value = "Failed to reset password.";
  }
}
</script>
