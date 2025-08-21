import { defineStore } from "pinia";
import type { Message } from "../types/message";
import api from "../api/axios";

export const useMessagesStore = defineStore("messages", {
  state: () => ({
    messages: [] as Message[],
    loading: false,
    error: null as string | null,
  }),

  getters: {
    getMessagesByProject: (state) => {
      return (projectId: number) =>
        state.messages.filter((msg) => Number(msg.project_id) === projectId);
    },
  },

  actions: {
    async fetchMessages(projectId: number) {
      this.loading = true;
      this.error = null;

      try {
        const response = await api.get(`/projects/${projectId}/messages`);
        // Extract array from resource
        const msgs = (response.data.data || []).map((msg: any) => ({
          ...msg,
          project_id: Number(msg.project_id),
          id: Number(msg.id),
          attachments: msg.attachments || [],
        }));

        // Replace only messages for this project
        this.messages = [
          ...this.messages.filter((m) => m.project_id !== projectId),
          ...msgs,
        ];
      } catch (err: any) {
        this.error = err.response?.data?.message || "Failed to fetch messages";
        console.error(err);
      } finally {
        this.loading = false;
      }
    },

    async sendMessage(projectId: number, body: string, file?: File) {
      const formData = new FormData();
      if (body) formData.append("body", body);
      if (file) formData.append("file", file);

      try {
        const response = await api.post(
          `/projects/${projectId}/messages`,
          formData,
          { headers: { "Content-Type": "multipart/form-data" } }
        );

        const msg = response.data.data;
        this.messages.push({
          ...msg,
          project_id: Number(msg.project_id),
          id: Number(msg.id),
          attachments: msg.attachments || [],
        });
      } catch (err: any) {
        this.error = err.response?.data?.message || "Failed to send message";
        throw err;
      }
    },
  },
});
