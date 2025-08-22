import { defineStore } from "pinia";
import api from "../api/axios";
import { useToast } from "vue-toastification";

const toast = useToast();

export const useProjectsStore = defineStore("projects", {
  state: () => ({
    projects: [],
    currentProject: null,
    loading: false,
    error: "",
    errors: {},
    // New pagination/sorting state
    page: 1,
    perPage: 10,
    total: 0,
    sortBy: "created_at",
    sortOrder: "desc",
  }),
  actions: {
    async fetchProjects({ paginate = false } = {}) {
      this.loading = true;
      this.error = "";
      try {
        if (paginate) {
          // Fetch paginated data from API (assumes backend supports pagination)
          const res = await api.get("/projects", {
            params: {
              page: this.page,
              per_page: this.perPage,
              sort: this.sortBy,
              order: this.sortOrder,
            },
          });
          this.projects = res.data.data;
          this.total = res.data.total;
        } else {
          // Legacy behavior: fetch all projects
          const res = await api.get("/projects");
          this.projects = res.data.sort(
            (a, b) => new Date(b.created_at) - new Date(a.created_at)
          );
        }
      } catch (err) {
        this.error = "Failed to fetch projects.";
      } finally {
        this.loading = false;
      }
    },

    setPage(p) {
      this.page = p;
      this.fetchProjects({ paginate: true });
    },

    setSort(sortBy, sortOrder) {
      this.sortBy = sortBy;
      this.sortOrder = sortOrder;
      this.fetchProjects({ paginate: true });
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
        const res = await api.post("/projects", data);
        this.projects.unshift(res.data); // add to top for visibility
        toast.success("Project created successfully!");
        if (typeof data === "object") {
          for (let key in data) {
            if (typeof data[key] === "string") data[key] = "";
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
        const res = await api.put(`/projects/${id}`, data);
        const index = this.projects.findIndex((p) => p.id === id);
        if (index !== -1) this.projects[index] = res.data;
        this.currentProject = res.data;
        toast.success("Project updated!");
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
