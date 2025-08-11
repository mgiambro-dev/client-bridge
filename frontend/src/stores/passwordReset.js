import { defineStore } from "pinia";
import api from "../api/axios";

export const usePasswordResetStore = defineStore("passwordReset", {
  state: () => ({
    loading: false,
    success: "",
    error: "",
    errors: {},
  }),
  actions: {
    async sendResetLink(email) {
      this._resetState();
      this.loading = true;

      try {
        await api.post("/forgot-password", { email });
        this.success = "Password reset link sent to your email.";
        return true;
      } catch (err) {
        this._handleError(err, "Error sending link.");
        return false;
      } finally {
        this.loading = false;
      }
    },

    async resetPassword(payload) {
      this._resetState();
      this.loading = true;

      try {
        await api.post("/reset-password", payload);
        this.success = "Password reset successful! You can now log in.";
        return true;
      } catch (err) {
        this._handleError(err, "Failed to reset password.");
        return false;
      } finally {
        this.loading = false;
      }
    },

    _resetState() {
      this.success = "";
      this.error = "";
      this.errors = {};
    },

    _handleError(err, defaultMessage) {
      if (err.response?.status === 422) {
        this.errors = err.response.data.errors || {};
      } else {
        this.error = defaultMessage;
      }
    }
  },
});
