import { defineStore } from "pinia";
import api from "../api/axios";
import { useNotificationStore } from "./notification";
import { loadStripe } from "@stripe/stripe-js";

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
        this.invoices = Array.isArray(res.data)
          ? res.data.sort(
              (a, b) => new Date(b.created_at) - new Date(a.created_at)
            )
          : [];
      } catch (err) {
        //  console.log(err);
        this.error = "Failed to fetch invoices.";
      } finally {
        this.loading = false;
      }
    },
    async fetchInvoice(id) {
      if (this.currentInvoice?.id === id) {
        return; // already loaded
      }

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
        const notification = useNotificationStore();

        // Make sure line_items is sent properly
        const payload = {
          ...form,
          line_items: form.line_items.map((item) => ({
            quantity: item.quantity,
            description: item.description,
            unit_price: item.unit_price,
          })),
        };

        const res = await api.post("/invoices", payload);

        // Add new invoice to the top
        this.invoices.unshift(res.data);
        notification.show("Invoice created successfully!", "success");

        // Reset form strings and line items
        for (let key in form) {
          if (key === "line_items") {
            form.line_items = [{ description: "", amount: 0 }];
          } else if (typeof form[key] === "string") {
            form[key] = "";
          }
        }

        return res.data;
      } catch (err) {
        if (err.response?.status === 422) {
          this.errors = err.response.data.errors || {};
        } else {
          this.error = "Failed to create invoice. Please try again.";
        }
      } finally {
        this.loading = false;
      }
    },
    async updateInvoice(id, form) {
      this.loading = true;
      this.error = "";
      this.errors = {};

      try {
        const notification = useNotificationStore();

        const payload = {
          ...form,
          line_items: form.line_items.map((item) => ({
            quantity: item.quantity,
            description: item.description,
            unit_price: item.unit_price,
          })),
        };

        const res = await api.put(`/invoices/${id}`, payload);

        // Update invoice in list
        const index = this.invoices.findIndex((i) => i.id === id);
        if (index !== -1) this.invoices[index] = res.data;
        this.currentInvoice = res.data;

        notification.show("Invoice updated successfully!", "success");

        return res.data;
      } catch (err) {
        if (err.response?.status === 422) {
          this.errors = err.response.data.errors || {};
        } else {
          this.error = "Failed to update invoice. Please try again.";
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

    async payInvoice(invoiceId) {
      try {
        console.log("Starting payment for invoice:", invoiceId);

        // Load Stripe instance with your public key
        const stripe = await loadStripe(import.meta.env.VITE_STRIPE_KEY);
        if (!stripe) {
          throw new Error("Stripe failed to load. Check your VITE_STRIPE_KEY.");
        }

        // Call backend endpoint to create Stripe checkout session
        const { data } = await api.post(`/invoices/${invoiceId}/pay`);
        console.log("Checkout session data from backend:", data);

        if (!data?.id) {
          throw new Error("No session ID returned from backend.");
        }

        // Redirect user to Stripe Checkout
        const result = await stripe.redirectToCheckout({ sessionId: data.id });
        if (result.error) {
          console.error("Stripe redirect error:", result.error.message);
          this.error = result.error.message;
        }
      } catch (err) {
        console.error("Payment failed:", err);
        this.error =
          err.response?.data?.message || err.message || "Payment failed";
      }
    },

    // Helper for template field errors
    fieldErrors(field) {
      return this.errors[field] || [];
    },
  },
});
