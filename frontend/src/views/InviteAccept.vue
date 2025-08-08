<template>
  <div class="p-6 max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-4">Accept Invitation</h1>
    <form @submit.prevent="acceptInvite">
      <div class="mb-4">
        <label>Name</label>
        <input v-model="name" type="text" class="w-full border rounded px-3 py-2" />
      </div>
      <div class="mb-4">
        <label>Password</label>
        <input v-model="password" type="password" class="w-full border rounded px-3 py-2" />
      </div>
      <div class="mb-4">
        <label>Confirm Password</label>
        <input v-model="password_confirmation" type="password" class="w-full border rounded px-3 py-2" />
      </div>
      <button class="bg-blue-600 text-white px-4 py-2 rounded">Complete Registration</button>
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
const name = ref("");
const password = ref("");
const password_confirmation = ref("");
const message = ref("");

onMounted(() => {
  token.value = route.query.token || "";
  email.value = route.query.email || "";
});

async function acceptInvite() {
  try {
    await api.post("/invite/accept", {
      token: token.value,
      email: email.value,
      name: name.value,
      password: password.value,
      password_confirmation: password_confirmation.value,
    });
    message.value = "Account setup complete! Redirecting to login...";
    setTimeout(() => router.push("/login"), 2000);
  } catch (err) {
    console.error(err);
    message.value = "Failed to accept invite.";
  }
}
</script>
