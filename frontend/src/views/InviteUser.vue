<script setup>
import { ref } from "vue";
import api from "../api/axios";
import { useToast } from "vue-toastification";

const toast = useToast();

const email = ref("");
const role = ref("client");
const loading = ref(false);

async function sendInvite() {
  try {
    loading.value = true;
    await api.post("/invite", { email: email.value, role: role.value });
    toast.success(`Invitation sent to ${email.value}`);
    email.value = "";
    role.value = "client";
  } catch (e) {
    console.error("Failed to invite user", e);
    toast.error(e.response?.data?.message || "Failed to send invite");
  } finally {
    loading.value = false;
  }
}
</script>

<template>
  <div class="max-w-md mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-xl font-bold mb-4">Invite User</h1>

    <form @submit.prevent="sendInvite" class="space-y-4">
      <div>
        <label class="block text-sm font-medium">Email</label>
        <input
          v-model="email"
          type="email"
          required
          class="w-full border rounded p-2"
        />
      </div>

      <div>
        <label class="block text-sm font-medium">Role</label>
        <select v-model="role" class="w-full border rounded p-2">
          <option value="client">Client</option>
          <option value="freelancer">Freelancer</option>
        </select>
      </div>

      <button
        type="submit"
        :disabled="loading"
        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
      >
        {{ loading ? "Sending..." : "Send Invite" }}
      </button>
    </form>
  </div>
</template>
