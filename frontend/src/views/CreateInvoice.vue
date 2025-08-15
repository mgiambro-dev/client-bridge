<template>
  <div class="max-w-2xl mx-auto p-6">
    <h1 class="text-xl font-bold mb-4">Create Invoice</h1>

    <InvoiceForm
      :mode="'create'"
      :invoice="invoice"
      :projects="projects"
      :freelancers="freelancers"
      :clients="clients"
      @create-invoice="handleCreate"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import InvoiceForm from "../components/InvoiceForm.vue";
import { useInvoicesStore } from "../stores/invoices";
import api from "../api/axios";

const invoicesStore = useInvoicesStore();

const invoice = ref({}); // empty invoice for create mode
const projects = ref([]);
const freelancers = ref([]);
const clients = ref([]);

onMounted(async () => {
  // Fetch projects, freelancers, clients in parallel
  const [projectsRes, freelancersRes, clientsRes] = await Promise.all([
    api.get("/projects"),
    api.get("/freelancers"),
    api.get("/clients"),
  ]);

  projects.value = projectsRes.data;
  freelancers.value = freelancersRes.data;
  clients.value = clientsRes.data;
});

function handleCreate(data) {
  invoicesStore.createInvoice(data);
}
</script>
