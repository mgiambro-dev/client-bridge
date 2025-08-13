import { defineStore } from "pinia";
import api from "../api/axios";
import { useNotificationStore } from "./notification";

export const useProjectsStore = defineStore("projects", {
  state: () => ({
    projects: [],
    currentProject: null,
    loading: false,
    error: "",
    errors: {},
  }),
  actions: {
    async fetchProjects() {
      this.loading = true;
      this.error = "";
      try {
        const res = await api.get("/projects");
         // Sort newest first based on created_at
        this.projects = res.data.sort(
          (a, b) => new Date(b.created_at) - new Date(a.created_at)
        );
      } catch (err) {
        this.error = "Failed to fetch projects.";
      } finally {
        this.loading = false;
      }
    },

    async fetchProject(id) {
      this.loading = true;
      this.error = "";
      try {
        const res = await api.get(`/projects/${id}`);
        this.currentProject = res.data;
      } catch (err) {
        this.error = "Failed to fetch project.";
      } finally {
        this.loading = false;
      }
    },

    async createProject(data) {
      this.errors = {};
      this.error = "";
      try {
        const notification = useNotificationStore();
        const res = await api.post("/projects", data);
        // Add new project to state
        this.projects.push(res.data);
        notification.show("Project created successfully!", "success");
        // Reset form object if passed by reference
        if (typeof data === "object") {
          for (let key in data) {
            if (typeof data[key] === "string") {
              data[key] = "";
            }
          }
        }

        return res.data;
      } catch (err) {
        if (err.response?.status === 422) {
          this.errors = err.response.data.errors || {};
        } else {
          this.error = "Failed to create project. Please try again.";
        }
      }
    },
    async updateProject(id, data) {
      this.loading = true;
      this.error = "";
      this.errors = {};

      try {
         const notification = useNotificationStore();
        const res = await api.put(`/projects/${id}`, data);
        // Update the project in the list
        const index = this.projects.findIndex((p) => p.id === id);
        if (index !== -1) this.projects[index] = res.data;
        this.currentProject = res.data;
        notification.show("Project updated!", "success");
      } catch (err) {
        if (err.response?.status === 422) {
          this.errors = err.response.data.errors || {};
        } else {
          this.error = "Failed to update project.";
        }
      } finally {
        this.loading = false;
      }
    },

    async deleteProject(id) {
      this.loading = true;
      this.error = "";
      try {
        await api.delete(`/projects/${id}`);
        this.projects = this.projects.filter((p) => p.id !== id);
      } catch {
        this.error = "Failed to delete project.";
      } finally {
        this.loading = false;
      }
    },
  },
});
