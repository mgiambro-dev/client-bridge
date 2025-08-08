<template>
  <div class="p-6 max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-4">My Profile</h1>

    <form @submit.prevent="updateProfile">
      <!-- Name -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1" for="name">Name</label>
        <input
          v-model="form.name"
          id="name"
          type="text"
          class="w-full border rounded px-3 py-2"
          :class="errors.name ? 'border-red-500' : ''"
        />
        <p v-if="errors.name" class="text-red-500 text-sm">{{ errors.name[0] }}</p>
      </div>

      <!-- Email -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1" for="email">Email</label>
        <input
          v-model="form.email"
          id="email"
          type="email"
          class="w-full border rounded px-3 py-2"
          :class="errors.email ? 'border-red-500' : ''"
        />
        <p v-if="errors.email" class="text-red-500 text-sm">{{ errors.email[0] }}</p>
      </div>

      <!-- Password -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1" for="password">New Password</label>
        <input
          v-model="form.password"
          id="password"
          type="password"
          class="w-full border rounded px-3 py-2"
          :class="errors.password ? 'border-red-500' : ''"
        />
        <p v-if="errors.password" class="text-red-500 text-sm">{{ errors.password[0] }}</p>
      </div>

      <!-- Confirm Password -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1" for="password_confirmation">Confirm Password</label>
        <input
          v-model="form.password_confirmation"
          id="password_confirmation"
          type="password"
          class="w-full border rounded px-3 py-2"
        />
      </div>

      <button
        type="submit"
        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
      >
        Save Changes
      </button>
    </form>

    <p v-if="formMessage" class="mt-4 text-green-600">{{ formMessage }}</p>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import api from "../api/axios";

const form = ref({
  name: "",
  email: "",
  password: "",
  password_confirmation: ""
});

const errors = ref({});
const formMessage = ref("");

onMounted(async () => {
  try {
    const res = await api.get("/user");
    form.value.name = res.data.name;
    form.value.email = res.data.email;
  } catch (err) {
    console.error("Failed to load profile", err);
  }
});

async function updateProfile() {
  errors.value = {};
  formMessage.value = "";

  try {
    const res = await api.put("/profile", form.value);

    // Update localStorage
    localStorage.setItem("user", JSON.stringify(res.data.user));

    formMessage.value = "Profile updated successfully!";
    form.value.password = "";
    form.value.password_confirmation = "";
  } catch (err) {
    if (err.response?.status === 422) {
      errors.value = err.response.data.errors;
    } else {
      console.error(err);
      formMessage.value = "Failed to update profile.";
    }
  }
}
</script>
