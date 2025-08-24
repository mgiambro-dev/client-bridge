import { defineStore } from "pinia";
import api from "../api/axios";
import { useToast } from "vue-toastification";

const toast = useToast();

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
    async fetchUser() {
      try {
        const res = await api.get("/user"); // backend route to get authenticated user
        this.user = res.data;
      } catch (err) {
        console.error("Failed to fetch user", err);
      }
    },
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
        // Post registration data
        await api.post("/register", data);

        toast.success("Registered successfully!");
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
        const res = await api.put("/profile", data, {
          headers: { Authorization: `Bearer ${this.token}` },
        });

        // Update local user state and localStorage
        this.user = res.data;
        toast.success("Profile Updated!");
        localStorage.setItem("user", JSON.stringify(this.user));
      } catch (err) {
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
