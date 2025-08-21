<script setup lang="ts">
import { ref } from 'vue'
import { useMessagesStore } from '../stores/messages'

const props = defineProps<{ projectId: number }>()
const store = useMessagesStore()

const body = ref('')
const file = ref<File | null>(null)
const error = ref<string | null>(null)
const sending = ref(false)

const MAX_FILE_SIZE = 10240 * 1024 // 10MB

const allowedTypes = [
  'image/jpeg',
  'image/png',
  'application/pdf',
  'application/msword',
  'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
  'text/plain',
]

const handleFileChange = (e: Event) => {
  error.value = null
  const target = e.target as HTMLInputElement
  if (target.files && target.files[0]) {
    const selected = target.files[0]
    if (!allowedTypes.includes(selected.type)) {
      error.value = 'File type not allowed.'
      file.value = null
      target.value = ''
      return
    }
    if (selected.size > MAX_FILE_SIZE) {
      error.value = 'File exceeds maximum size of 10MB.'
      file.value = null
      target.value = ''
      return
    }
    file.value = selected
  }
}

const removeFile = () => {
  file.value = null
  error.value = null
  const input = document.getElementById('fileInput') as HTMLInputElement
  if (input) input.value = ''
}

const send = async () => {
  if (!body.value && !file.value) return

  sending.value = true
  error.value = null

  try {
    await store.sendMessage(props.projectId, body.value, file.value || undefined)
    body.value = ''
    removeFile()
  } catch (err: any) {
    console.error(err)
    error.value = err.response?.data?.message || 'Failed to send message.'
  } finally {
    sending.value = false
  }
}
</script>

<template>
  <div class="flex flex-col gap-2 border-t pt-3">
    <!-- Text input and send button -->
    <div class="flex items-center gap-2">
      <input
        v-model="body"
        type="text"
        placeholder="Type a message..."
        class="flex-1 border rounded-xl px-3 py-2"
        :disabled="sending"
      />
      <input
        id="fileInput"
        type="file"
        class="hidden"
        @change="handleFileChange"
      />
      <label
        for="fileInput"
        class="cursor-pointer px-3 py-2 border rounded-xl bg-gray-100 hover:bg-gray-200"
      >
        📎
      </label>
      <button
        @click="send"
        class="px-4 py-2 bg-blue-600 text-white rounded-xl"
        :disabled="sending"
      >
        {{ sending ? 'Sending...' : 'Send' }}
      </button>
    </div>

    <!-- Show selected file with remove option -->
    <div v-if="file" class="flex items-center gap-1 text-gray-600 text-sm">
      <span>{{ file.name }}</span>
      <button
        @click="removeFile"
        type="button"
        class="text-red-500 hover:text-red-700"
      >
        ✕
      </button>
    </div>

    <!-- Error messages -->
    <div v-if="error" class="text-red-500 text-sm">
      {{ error }}
    </div>
  </div>
</template>
