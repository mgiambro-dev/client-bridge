import { defineStore } from "pinia";
import api from "../api/axios";
import { loadStripe } from "@stripe/stripe-js";
import { useToast } from "vue-toastification";

const toast = useToast();

export const useInvoicesStore = defineStore("invoices", {
  state: () => ({
    invoices: [],
    currentInvoice: null,
    loading: false,
    error: "",
    errors: {},
    // Pagination & sorting
    page: 1,
    perPage: 10,
    total: 0,
    sortBy: "created_at",
    sortOrder: "desc",
  }),
  actions: {
    async fetchInvoices({ paginate = false } = {}) {
      this.loading = true;
      this.error = "";
      try {
        if (paginate) {
          const res = await api.get("/invoices", {
            params: {
              page: this.page,
              per_page: this.perPage,
              sort: this.sortBy,
              order: this.sortOrder,
            },
          });
          this.invoices = res.data.data;
          this.total = res.data.total;
        } else {
          const res = await api.get("/invoices");
          this.invoices = Array.isArray(res.data)
            ? res.data.sort(
                (a, b) => new Date(b.created_at) - new Date(a.created_at)
              )
            : [];
        }
      } catch (err) {
        this.error = "Failed to fetch invoices.";
      } finally {
        this.loading = false;
      }
    },

    setPage(p) {
      this.page = p;
      this.fetchInvoices({ paginate: true });
    },

    setSort(sortBy, sortOrder) {
      this.sortBy = sortBy;
      this.sortOrder = sortOrder;
      this.fetchInvoices({ paginate: true });
    },

    async fetchInvoice(id) {
      if (this.currentInvoice?.id === id) return;
      this.loading = true;
      this.error = "";
      try {
        const res = await api.get(`/invoices/${id}`);
        this.currentInvoice = res.data;
        this.errors = {};
      } catch (err) {
        this.error = "Failed to fetch invoice.";
        this.currentInvoice = null;
      } finally {
        this.loading = false;
      }
    },

    async createInvoice(form) {
      this.loading = true;
      this.error = "";
      this.errors = {};
      try {
        const payload = {
          ...form,
          line_items: form.line_items.map((item) => ({
            quantity: item.quantity,
            description: item.description,
            unit_price: item.unit_price,
          })),
        };
        const res = await api.post("/invoices", payload);
        this.invoices.unshift(res.data);
        toast.success("Invoice created successfully!");
        for (let key in form) {
          if (key === "line_items") {
            form.line_items = [{ description: "", amount: 0 }];
          } else if (typeof form[key] === "string") {
            form[key] = "";
          }
        }
        return res.data;
      } catch (err) {
        if (err.response?.status === 422) this.errors = err.response.data.errors || {};
        else this.error = "Failed to create invoice. Please try again.";
      } finally {
        this.loading = false;
      }
    },

    async updateInvoice(id, form) {
      this.loading = true;
      this.error = "";
      this.errors = {};
      try {
        const payload = {
          ...form,
          line_items: form.line_items.map((item) => ({
            quantity: item.quantity,
            description: item.description,
            unit_price: item.unit_price,
          })),
        };
        const res = await api.put(`/invoices/${id}`, payload);
        const index = this.invoices.findIndex((i) => i.id === id);
        if (index !== -1) this.invoices[index] = res.data;
        this.currentInvoice = res.data;
        toast.success("Invoice updated successfully!");
        return res.data;
      } catch (err) {
        if (err.response?.status === 422) this.errors = err.response.data.errors || {};
        else this.error = "Failed to update invoice. Please try again.";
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
        toast.info("Invoice deleted");
      } catch {
        this.error = "Failed to delete invoice.";
      } finally {
        this.loading = false;
      }
    },

    async payInvoice(invoiceId) {
      try {
        const stripe = await loadStripe(import.meta.env.VITE_STRIPE_KEY);
        if (!stripe) throw new Error("Stripe failed to load.");

        const { data } = await api.post(`/invoices/${invoiceId}/pay`);
        if (!data?.id) throw new Error("No session ID returned.");

        const result = await stripe.redirectToCheckout({ sessionId: data.id });
        if (result.error) this.error = result.error.message;
      } catch (err) {
        this.error = err.response?.data?.message || err.message || "Payment failed";
      }
    },

    fieldErrors(field) {
      return this.errors[field] || [];
    },
  },
});
