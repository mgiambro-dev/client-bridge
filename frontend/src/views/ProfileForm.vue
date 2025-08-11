<template>
  <div class="max-w-lg mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-xl font-bold mb-4">Profile Settings</h1>

    <form @submit.prevent="updateProfile" class="space-y-4">
      <!-- Name -->
      <div>
        <label class="block text-sm font-medium text-gray-700">Name</label>
        <input
          v-model="name"
          type="text"
          class="mt-1 block w-full border rounded-md shadow-sm px-3 py-2"
        />
        <p v-if="errors && errors.name" class="mt-1 text-sm text-red-600">
          {{ errors.name[0] }}
        </p>
      </div>

      <!-- Email -->
      <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input
          v-model="email"
          type="email"
          class="mt-1 block w-full border rounded-md shadow-sm px-3 py-2"
        />
        <p v-if="errors && errors.email" class="mt-1 text-sm text-red-600">
          {{ errors.email[0] }}
        </p>
      </div>

      <!-- Password (optional) -->
      <div>
        <label class="block text-sm font-medium text-gray-700"
          >New Password</label
        >
        <input
          v-model="password"
          type="password"
          placeholder="Leave blank to keep current password"
          class="mt-1 block w-full border rounded-md shadow-sm px-3 py-2"
        />
        <p v-if="errors && errors.password" class="mt-1 text-sm text-red-600">
          {{ errors.password[0] }}
        </p>
      </div>

      <!-- Password Confirmation -->
      <div>
        <label class="block text-sm font-medium text-gray-700"
          >Confirm New Password</label
        >
        <input
          v-model="passwordConfirmation"
          type="password"
          placeholder="Confirm new password"
          class="mt-1 block w-full border rounded-md shadow-sm px-3 py-2"
        />
      </div>

      <!-- General error -->
      <p v-if="error" class="text-sm text-red-600">{{ error }}</p>

      <button
        type="submit"
        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
      >
        Update Profile
      </button>
    </form>
  </div>
</template>

<script setup>
import { ref, watch, onMounted } from "vue";
import { useAuthStore } from "../stores/auth";
import { useRouter } from 'vue-router'

const authStore = useAuthStore();
const router = useRouter();

const name = ref("");
const email = ref("");
const password = ref("");
const passwordConfirmation = ref("");

const errors = ref({});
const error = ref("");

onMounted(() => {
  if (authStore.user) {
    name.value = authStore.user.name;
    email.value = authStore.user.email;
  }
});

watch(
  () => authStore.errors,
  (newErrors) => {
    errors.value = newErrors;
  }
);
watch(
  () => authStore.error,
  (newError) => {
    error.value = newError;
  }
);

async function updateProfile() {
  error.value = "";
  errors.value = {};

  await authStore.updateProfile({
    name: name.value,
    email: email.value,
    password: password.value,
    password_confirmation: passwordConfirmation.value,
  });

  // After calling register, check if any errors exist in the store:
  if (!authStore.error && Object.keys(authStore.errors).length === 0) {
    router.push("/dashboard");
  } else {
    // Update local error refs to display in your form if you want
    error.value = authStore.error;
    errors.value = authStore.errors;
  }
}
</script>
