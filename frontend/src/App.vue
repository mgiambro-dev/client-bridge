<script setup>
import { useAuthStore } from "./stores/auth";
import { useRouter } from "vue-router";
import Notification from "./components/Notification.vue";

const auth = useAuthStore();
const router = useRouter();

function logout() {
  auth.logout();
  router.push("/login");
}
</script>

<template>
  <nav class="p-4 bg-gray-100 flex justify-between">
    <div>
      <router-link to="/">Home</router-link>
    </div>
    <div>
      <template v-if="auth.isAuthenticated">
        <router-link to="/dashboard" class="mr-4">Dashboard</router-link>
        <router-link to="/projects" class="mr-4">Projects</router-link>
        <router-link to="/invoices" class="mr-4">Invoices</router-link>
        <router-link to="/profile" class="mr-4">Profile</router-link>
        <button
          @click="logout"
          class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600"
        >
          Logout
        </button>
      </template>
      <template v-else>
        <router-link to="/login" class="mr-4">Login</router-link>
        <router-link to="/register">Register</router-link>
      </template>
    </div>
  </nav>

  <router-view />
  <Notification />
</template>
