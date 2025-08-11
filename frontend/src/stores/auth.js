import { defineStore } from "pinia";
import api from "../api/axios";

export const useAuthStore = defineStore("auth", {
  state: () => ({
    user: JSON.parse(localStorage.getItem("user")) || null,
    token: localStorage.getItem("token") || "",
    errors: {},
    error: "",
  }),
  getters: {
    isAuthenticated: (state) => !!state.token && !!state.user,
  },
  actions: {
    async login(credentials) {
      this.errors = {};
      this.error = "";
      
      try {
        const res = await api.post("/login", credentials);
        this.token = res.data.access_token;
        localStorage.setItem("token", this.token);

        const userRes = await api.get("/user", {
          headers: { Authorization: `Bearer ${this.token}` },
        });
        this.user = userRes.data;
        localStorage.setItem("user", JSON.stringify(this.user));
      } catch (err) {
        if (err.response?.status === 422) {
          this.errors = err.response.data.errors || {};
        } else {
          this.error = "Invalid credentials. Please try again.";
        }
      }
    },

    async register(data) {
      this.errors = {};
      this.error = "";
      try {
        // Post registration data
        await api.post("/register", data);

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
