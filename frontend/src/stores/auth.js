import { defineStore } from "pinia";
import api from "../api/axios";
import { useNotificationStore } from "./notification";

export const useAuthStore = defineStore("auth", {
  state: () => ({
    user: JSON.parse(localStorage.getItem("user")) || null,
    token: localStorage.getItem("token") || "",
    errors: {},
    error: "",
  }),
  getters: {
    isAuthenticated: (state) => !!state.token && !!state.user,
    isAdmin: (state) => state.user?.role === "admin",
    isClient: (state) => state.user?.role === "client",
    isFreelancer: (state) => state.user?.role === "freelancer",
  },
  actions: {
    // stores/auth.js (actions)
    async login(credentials) {
      this.errors = {};
      this.error = "";

      try {
        const res = await api.post("/login", credentials);
        this.token = res.data.access_token;
        localStorage.setItem("token", this.token);

        api.defaults.headers.common["Authorization"] = `Bearer ${this.token}`;

        const userRes = await api.get("/user");
        this.user = userRes.data;
        localStorage.setItem("user", JSON.stringify(this.user));

        return true; // ✅ success
      } catch (err) {
        if (err.response?.status === 422) {
          this.errors = err.response.data.errors || {};
        } else if (err.response?.status === 401) {
          this.error = "Invalid credentials. Please try again.";
        } else {
          this.error = "An unexpected error occurred.";
        }

        this.token = "";
        localStorage.removeItem("token");
        delete api.defaults.headers.common["Authorization"];

        return false; // ❌ failure
      }
    },
    async register(data) {
      this.errors = {};
      this.error = "";
      try {
        const notification = useNotificationStore();
        // Post registration data
        await api.post("/register", data);

        notification.show("Registered successfully!", "success");
        // Optionally, auto-login after register (common pattern)
        await this.login({ email: data.email, password: data.password });
      } catch (err) {
        if (err.response?.status === 422) {
          this.errors = err.response.data.errors || {};
        } else {
          this.error = "Registration failed. Please try again.";
        }
      }
    },

    async updateProfile(data) {
      this.errors = {};
      this.error = "";

      try {
        const notification = useNotificationStore();
        const res = await api.put("/profile", data, {
          headers: { Authorization: `Bearer ${this.token}` },
        });

        // Update local user state and localStorage
        this.user = res.data;
        notification.show("Profile Updated!", "success");
        localStorage.setItem("user", JSON.stringify(this.user));
      } catch (err) {
        console.log(err);
        if (err.response?.status === 422) {
          this.errors = err.response.data.errors || {};
        } else {
          this.error = "Failed to update profile. Please try again.";
        }
      }
    },

    logout() {
      this.token = "";
      this.user = null;
      localStorage.removeItem("token");
      localStorage.removeItem("user");
    },
  },
});
