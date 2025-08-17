<template>
  <div class="max-w-4xl mx-auto p-6">
    <!-- Loading -->
    <div v-if="invoicesStore.loading" class="text-gray-500">Loading invoice...</div>

    <!-- Error -->
    <div v-else-if="invoicesStore.error" class="text-red-600">{{ invoicesStore.error }}</div>

    <!-- Not found -->
    <div v-else-if="!invoice">
      <p class="text-gray-500">Invoice not found.</p>
    </div>

    <!-- Invoice Form -->
    <div v-else>
      <h1 class="text-xl font-bold mb-4">View Invoice #{{ invoice.id }}</h1>
      <InvoiceForm
        :invoice="invoice"
        :projects="projects"
        :freelancers="freelancers"
        :clients="clients"
        mode="view"
      />
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { useRoute } from "vue-router";
import { useInvoicesStore } from "../stores/invoices";
import InvoiceForm from "../components/InvoiceForm.vue";
import api from "../api/axios";

const route = useRoute();
const invoicesStore = useInvoicesStore();

const invoice = computed(() => invoicesStore.currentInvoice);

// These hold the fetched arrays
const projects = ref([]);
const freelancers = ref([]);
const clients = ref([]);

onMounted(async () => {
  await invoicesStore.fetchInvoice(route.params.id);

  try {
    const [projectsRes, freelancersRes, clientsRes] = await Promise.all([
      api.get("/projects"),
      api.get("/freelancers"),
      api.get("/clients"),
    ]);
    projects.value = projectsRes.data;
    freelancers.value = freelancersRes.data;
    clients.value = clientsRes.data;
  } catch (err) {
    console.error("Failed to fetch projects/freelancers/clients", err);
  }
});
</script>
