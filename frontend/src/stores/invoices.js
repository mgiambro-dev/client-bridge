import { defineStore } from "pinia";
import api from "../api/axios";
import { useNotificationStore } from "./notification";

export const useInvoicesStore = defineStore("invoices", {
  state: () => ({
    invoices: [],
    currentInvoice: null,
    loading: false,
    error: "",
    errors: {},
  }),

  actions: {
    async fetchInvoices() {
      this.loading = true;
      this.error = "";
      try {
        const res = await api.get("/invoices");
        // Sort newest first based on created_at
        this.invoices = res.data.sort(
          (a, b) => new Date(b.created_at) - new Date(a.created_at)
        );
      } catch (err) {
        this.error = "Failed to fetch invoices.";
      } finally {
        this.loading = false;
      }
    },
    async fetchInvoice(id) {
      this.loading = true;
      this.error = "";
      try {
        const res = await api.get(`/invoices/${id}`);
        this.currentInvoice = res.data;
      } catch (err) {
        this.error = "Failed to fetch invoice.";
      } finally {
        this.loading = false;
      }
    },

    async createInvoice(data) {
      this.errors = {};
      this.error = "";
      try {
        const notification = useNotificationStore();
        const res = await api.post("/invoices", data);

        // Add the new invoice to the top of the list
        this.invoices.unshift(res.data);
        notification.show("Invoice created successfully!", "success");

        // Reset form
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
          this.error = "Failed to create invoice. Please try again.";
        }
      }
    },

    async updateInvoice(id, data) {
      this.loading = true;
      this.error = "";
      this.errors = {};
      try {
        const notification = useNotificationStore();
        const res = await api.put(`/invoices/${id}`, data);
        const index = this.invoices.findIndex((i) => i.id === id);
        if (index !== -1) this.invoices[index] = res.data;
        this.currentInvoice = res.data;
        notification.show("Invoice updated successfully!", "success");
      } catch (err) {
        if (err.response?.status === 422) {
          this.errors = err.response.data.errors || {};
        } else {
          this.error = "Failed to update invoice.";
        }
      } finally {
        this.loading = false;
      }
    },

    async deleteInvoice(id) {
      this.loading = true;
      this.error = "";
      try {
        await api.delete(`/invoices/${id}`);
        this.invoices = this.invoices.filter((i) => i.id !== id);
        useNotificationStore().show("Invoice deleted.", "success");
      } catch {
        this.error = "Failed to delete invoice.";
      } finally {
        this.loading = false;
      }
    },
  },
});
