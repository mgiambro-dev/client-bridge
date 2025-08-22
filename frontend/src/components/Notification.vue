<template>
  <!-- Legacy. Replaced with vue-toastification -->
  <transition name="fade">
    <div
      v-if="notification.message"
      :class="['notification', notification.type]"
    >
      {{ notification.message }}
    </div>
  </transition>
</template>

<script setup>
import { computed } from "vue";
import { useNotificationStore } from "../stores/notification";

const notification = useNotificationStore();
</script>

<style>
.notification {
  position: fixed;
  top: 1rem;
  left: 50%;
  transform: translateX(-50%);
  padding: 1rem 1.5rem;
  border-radius: 4px;
  color: white;
  font-weight: 600;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
  z-index: 9999;
}
.notification.success {
  background-color: #22c55e; /* green */
}
.notification.error {
  background-color: #ef4444; /* red */
}
.notification.info {
  background-color: #3b82f6; /* blue */
}
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
