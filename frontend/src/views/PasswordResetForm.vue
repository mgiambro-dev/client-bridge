<template>
  <div class="p-6 max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-4">Reset Password</h1>

    <form @submit.prevent="handleResetPassword" class="space-y-4">
      <div>
        <label>New Password</label>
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
        :disabled="resetStore.loading"
        class="bg-blue-600 text-white px-4 py-2 rounded disabled:opacity-50"
      >
        <span v-if="resetStore.loading">Processing...</span>
        <span v-else>Reset</span>
      </button>
    </form>

    <p v-if="resetStore.success" class="mt-4 text-green-600">
      {{ resetStore.success }}
    </p>
    <p v-if="resetStore.error" class="mt-4 text-red-600">
      {{ resetStore.error }}
    </p>
  </div>
</template>

<script setup>
import { reactive, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import { usePasswordResetStore } from "../stores/passwordReset";

const route = useRoute();
const router = useRouter();
const resetStore = usePasswordResetStore();

const form = reactive({
  token: "",
  email: "",
  password: "",
  password_confirmation: "",
});

const errors = resetStore.errors;

onMounted(() => {
  form.token = route.query.token || "";
  form.email = route.query.email || "";
});

async function handleResetPassword() {
  const success = await resetStore.resetPassword(form);
  if (success) {
    setTimeout(() => router.push("/login"), 2000);
  }
}
</script>
