// stores/invite.js
import { defineStore } from "pinia";
import api from "../api/axios";

export const useInviteStore = defineStore("invite", {
  state: () => ({
    loading: false,
    error: null,
    success: null,
    errors: {},
  }),
  actions: {
    async acceptInvite(form) {
      this.loading = true;
      this.error = null;
      this.success = null;
      this.errors = {};

      try {
        await api.post("/reset-password", {
          token: form.token,
          email: form.email,
          password: form.password,
          password_confirmation: form.password_confirmation,
        });

        this.success = "Password set successfully! You can now log in.";
        return true;
      } catch (err) {
        if (err.response?.data?.errors) {
          this.errors = err.response.data.errors;
        }
        this.error = err.response?.data?.message || "Something went wrong.";
        return false;
      } finally {
        this.loading = false;
      }
    },
  },
});
