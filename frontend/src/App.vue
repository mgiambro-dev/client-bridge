<template>
  <div>
    <h1>Client Bridge</h1>
    <nav>
      <router-link to="/">App</router-link> |
      <router-link to="/home">Home | </router-link>
      <button @click="logout" class="text-red-500">Logout</button>
    </nav>
    <router-view />
  </div>
</template>

<style scoped>
nav {
  margin-bottom: 20px;
}
</style>

<script setup>
// import HelloWorld from './components/HelloWorld.vue'
import { RouterLink, RouterView, useRouter } from "vue-router";

const router = useRouter();

async function logout() {
  try {
    await api.post("/logout");
  } catch (err) {
    console.error("Logout failed", err);
  } finally {
    localStorage.removeItem("token");
    localStorage.removeItem("user");
    router.push("/login");
  }
}
</script>
