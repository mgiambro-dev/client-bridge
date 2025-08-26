<template>
  <div class="max-w-4xl mx-auto p-6">
    <!-- Loading -->
    <div v-if="invoicesStore.loading" class="text-gray-500">
      Loading invoice...
    </div>

    <!-- Error -->
    <div v-else-if="invoicesStore.error" class="text-red-600">
      {{ invoicesStore.error }}
    </div>

    <!-- Not found -->
    <div v-else-if="!invoice">
      <p class="text-gray-500">Invoice not found.</p>
    </div>

    <!-- Invoice Form -->
    <div v-else>
      <h1 class="text-xl font-bold mb-4">View Invoice #{{ invoice.id }}</h1>

      <div class="max-w-2xl mx-auto">
        <InvoiceForm
          :invoice="invoice"
          :projects="projects"
          :freelancers="freelancers"
          :clients="clients"
          mode="view"
        />

        <!-- Pay Button -->
        <div
          v-if="invoice.status === 'unpaid' && userRole === 'client'"
          class="mt-6 flex justify-end"
        >
          <button
            @click="handlePay"
            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
          >
            Pay with Card
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { useRoute } from "vue-router";
import { useInvoicesStore } from "../stores/invoices";
import { useAuthStore } from "../stores/auth";
import InvoiceForm from "../components/InvoiceForm.vue";
import api from "../api/axios";
import { useToast } from "vue-toastification";

const toast = useToast();
const route = useRoute();
const invoicesStore = useInvoicesStore();
const authStore = useAuthStore();

const invoice = computed(() => invoicesStore.currentInvoice);
const userRole = computed(() => authStore.user?.role || "");

// Arrays for dropdowns
const projects = ref([]);
const freelancers = ref([]);
const clients = ref([]);

// Fetch invoice and dropdown data
onMounted(async () => {
  // ✅ Always fetch invoice first
  await invoicesStore.fetchInvoice(route.params.id);

  // ✅ Handle Stripe redirect query param
  if (route.query.paid === "1") {
    try {
      await api.post(`/invoices/${route.params.id}/mark-paid`);
      await invoicesStore.fetchInvoice(route.params.id); // refresh UI with updated status
      toast.success("Payment confirmed! Thank you.");
    } catch (err) {
      console.error("Failed to mark invoice as paid", err);
    }
  }

  try {
    const requests = [api.get("/projects/all")];

    // Only fetch freelancers & clients if user is admin
    if (userRole.value === "admin") {
      requests.push(api.get("/freelancers"));
      requests.push(api.get("/clients"));
    }

    const [projectsRes, freelancersRes, clientsRes] = await Promise.all(
      requests.map((p) => p.catch(() => ({ data: [] }))) // fallback if one request fails
    );

    projects.value = projectsRes.data || [];
    freelancers.value = freelancersRes?.data || [];
    clients.value = clientsRes?.data || [];
  } catch (err) {
    console.error("Failed to fetch projects/freelancers/clients", err);
  }
});

async function handlePay() {
  try {
    await invoicesStore.payInvoice(route.params.id);
    toast.success("Payment started. You’ll be redirected to Stripe.");
  } catch (err) {
    console.error("Payment failed:", err);
    invoicesStore.error = "Payment could not be started.";
    toast.error("Payment could not be started.");
  }
}
</script>
