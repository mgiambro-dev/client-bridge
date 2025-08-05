<script setup>
// import HelloWorld from './components/HelloWorld.vue'
import { RouterLink, RouterView } from "vue-router";
</script>

<template>
  <div>
    <h1>My Vue App</h1>
    <nav>
      <router-link to="/">App</router-link> |
      <router-link to="/home">Home</router-link>
    </nav>
    <router-view />
  </div>
</template>

<style scoped>
nav {
  margin-bottom: 20px;
}
</style>
