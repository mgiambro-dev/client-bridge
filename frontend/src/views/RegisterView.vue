<template>
  <div class="p-6 max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-4">Register</h1>

    <form @submit.prevent="register">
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
        <label class="block text-sm font-medium mb-1" for="password">Password</label>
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

      <!-- Role -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Role</label>
        <select
          v-model="form.role"
          class="w-full border rounded px-3 py-2"
          :class="errors.role ? 'border-red-500' : ''"
        >
          <option disabled value="">Select a role</option>
          <option value="freelancer">Freelancer</option>
          <option value="client">Client</option>
        </select>
        <p v-if="errors.role" class="text-red-500 text-sm">{{ errors.role[0] }}</p>
      </div>

      <button
        type="submit"
        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
      >
        Register
      </button>
    </form>

    <p v-if="formMessage" class="mt-4 text-green-600">{{ formMessage }}</p>
  </div>
</template>

<script setup>
import { ref } from "vue";
import api from "../api/axios";
import { useRouter } from "vue-router";

const router = useRouter();

const form = ref({
  name: "",
  email: "",
  password: "",
  password_confirmation: "",
  role: "",
});

const errors = ref({});
const formMessage = ref("");

async function register() {
  errors.value = {};
  formMessage.value = "";

  try {
    const res = await api.post("/register", form.value);

    // Store token & user in localStorage
    localStorage.setItem("token", res.data.access_token);
    localStorage.setItem("user", JSON.stringify(res.data.user));

    formMessage.value = "Registration successful!";
    router.push("/dashboard");
  } catch (err) {
    if (err.response?.status === 422) {
      errors.value = err.response.data.errors;
    } else {
      console.error(err);
      formMessage.value = "Registration failed. Please try again.";
    }
  }
}
</script>
