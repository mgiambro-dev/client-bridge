import { defineStore } from "pinia";
import api from "../api/axios";

export const useInviteStore = defineStore("invite", {
  state: () => ({
    loading: false,
    success: "",
    error: "",
    errors: {},
  }),
  actions: {
    async acceptInvite(payload) {
      this.loading = true;
      this.error = "";
      this.errors = {};
      this.success = "";

      try {
        await api.post("/invite/accept", payload);
        this.success = "Account setup complete! Redirecting to login...";
        return true;
      } catch (err) {
        if (err.response?.status === 422) {
          this.errors = err.response.data.errors || {};
        } else {
          this.error = "Failed to accept invite.";
        }
        return false;
      } finally {
        this.loading = false;
      }
    },
  },
});
