<template>
  <div class="p-6 max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-4">Accept Invitation</h1>
    <form @submit.prevent="handleAcceptInvite" class="space-y-4">
      <div>
        <label>Name</label>
        <input
          v-model="form.name"
          type="text"
          class="w-full border rounded px-3 py-2"
        />
        <p v-if="errors.name" class="text-sm text-red-600">
          {{ errors.name[0] }}
        </p>
      </div>
      <div>
        <label>Password</label>
        <input
          v-model="form.password"
          type="password"
          class="w-full border rounded px-3 py-2"
        />
        <p v-if="errors.password" class="text-sm text-red-600">
          {{ errors.password[0] }}
        </p>
      </div>
      <div>
        <label>Confirm Password</label>
        <input
          v-model="form.password_confirmation"
          type="password"
          class="w-full border rounded px-3 py-2"
        />
      </div>
      <button
        type="submit"
        :disabled="inviteStore.loading"
        class="bg-blue-600 text-white px-4 py-2 rounded disabled:opacity-50"
      >
        <span v-if="inviteStore.loading">Processing...</span>
        <span v-else>Complete Registration</span>
      </button>
    </form>
    <p v-if="inviteStore.success" class="mt-4 text-green-600">
      {{ inviteStore.success }}
    </p>
    <p v-if="inviteStore.error" class="mt-4 text-red-600">
      {{ inviteStore.error }}
    </p>
  </div>
</template>
<script setup>
import { reactive, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useInviteStore } from "../stores/invite";
const route = useRoute();
const router = useRouter();
const inviteStore = useInviteStore();
const form = reactive({
  token: "",
  email: "",
  name: "",
  password: "",
  password_confirmation: "",
});
const errors = inviteStore.errors;
onMounted(() => {
  form.token = route.query.token || "";
  form.email = route.query.email || "";
});
async function handleAcceptInvite() {
  const success = await inviteStore.acceptInvite(form);
  if (success) {
    setTimeout(() => router.push("/login"), 2000);
  }
}
</script>
