import { defineStore } from 'pinia'
import { ref } from 'vue'
// DEPRECATED 
export const useNotificationStore = defineStore('notification', () => {
  const message = ref('')
  const type = ref('') // e.g. 'success', 'error', 'info'

  function show(msg, msgType = 'success', duration = 3000) {
    message.value = msg
    type.value = msgType
    // Clear after duration
    setTimeout(() => {
      message.value = ''
      type.value = ''
    }, duration)
  }

  function clear() {
    message.value = ''
    type.value = ''
  }

  return { message, type, show, clear }
})
