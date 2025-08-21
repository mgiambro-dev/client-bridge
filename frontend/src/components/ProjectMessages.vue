<script setup lang="ts">
import { ref, onMounted, computed, nextTick } from "vue";
import { useMessagesStore } from "../stores/messages";
import MessageInput from "./MessageInput.vue";
import type { Message } from "../types/message";
import axios from "axios";

const props = defineProps<{ projectId: number }>();
const messagesStore = useMessagesStore();

const loading = ref(false);
const error = ref<string | null>(null);
const containerRef = ref<HTMLDivElement | null>(null);

// Computed messages for this project
const messages = computed<Message[]>(() =>
  messagesStore.getMessagesByProject(props.projectId)
);

// Scroll to bottom
const scrollToBottom = () => {
  if (containerRef.value) {
    containerRef.value.scrollTop = containerRef.value.scrollHeight;
  }
};

// Fetch messages
const fetchMessages = async () => {
  loading.value = true;
  error.value = null;
  try {
    await messagesStore.fetchMessages(props.projectId);
    await nextTick();
    scrollToBottom();
  } catch (err) {
    error.value = "Failed to load messages.";
    console.error(err);
  } finally {
    loading.value = false;
  }
};

const downloadAttachment = async (attachment: any) => {
  try {
    // Get the signed URL
    const { data } = await axios.get(`/attachments/${attachment.id}/signed`);
    const url = data.url;

    // Download the file
    const response = await axios.get(url, { responseType: "blob" });
    const blob = new Blob([response.data]);
    const link = document.createElement("a");
    link.href = window.URL.createObjectURL(blob);
    link.download = attachment.file_name;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  } catch (err) {
    console.error("Failed to download attachment:", err);
    alert("You are not authorized to download this file or it does not exist.");
  }
};

// Watch for new messages and auto-scroll
messagesStore.$subscribe(() => nextTick(scrollToBottom));

onMounted(fetchMessages);
</script>

<template>
  <div class="flex flex-col h-full">
    <div
      ref="containerRef"
      class="flex-1 overflow-y-auto p-3 border rounded mb-3 space-y-2"
    >
      <div v-if="loading" class="text-gray-500">Loading messages...</div>
      <div v-else-if="error" class="text-red-600">{{ error }}</div>
      <div v-else-if="messages.length === 0" class="text-gray-400 text-center">
        No messages yet.
      </div>
      <div v-else>
        <div
          v-for="msg in messages"
          :key="msg.id"
          class="p-2 border rounded-lg mb-2"
        >
          <p class="text-sm text-gray-500">
            {{ msg.sender_name || msg.sender_email }} •
            {{ new Date(msg.created_at).toLocaleString() }}
          </p>
          <p>{{ msg.body }}</p>

          <div v-if="msg.attachments?.length">
            <a
              v-for="att in msg.attachments"
              :key="att.id"
              href="#"
              @click.prevent="downloadAttachment(att)"
              class="text-blue-600 underline mr-2"
            >
              {{ att.file_name }}
            </a>
          </div>
        </div>
      </div>
    </div>

    <MessageInput :projectId="props.projectId" />
  </div>
</template>

<style scoped>
.flex-1 {
  scroll-behavior: smooth;
}
</style>
