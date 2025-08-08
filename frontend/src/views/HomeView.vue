<template>
  <div>
    <h1 class="text-blue-500">Vue + Laravel API Test</h1>
    <p v-if="loading">Loading...</p>
    <p v-else>{{ message }}</p>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";

const message = ref("");
const loading = ref(true);

onMounted(async () => {
  try {
    const res = await fetch("http://localhost/api/test");
    const data = await res.json();
    message.value = data.message;
  } catch (err) {
    message.value = "Failed to fetch";
  } finally {
    loading.value = false;
  }
});
</script>
