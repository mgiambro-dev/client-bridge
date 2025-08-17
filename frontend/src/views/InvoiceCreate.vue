<template>
  <div class="max-w-2xl mx-auto p-6">
    <h1 class="text-xl font-bold mb-4">Create Invoice</h1>

    <InvoiceForm
      mode="create"
      :invoice="invoice"
      :projects="projects"
      :freelancers="freelancers"
      :clients="clients"
      :errors="invoicesStore.errors"
      :error="invoicesStore.error"
      :user-role="invoicesStore.authUser?.role || ''"
      @submit="handleCreate"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router";
import InvoiceForm from "../components/InvoiceForm.vue";
import { useInvoicesStore } from "../stores/invoices";
import api from "../api/axios";

const router = useRouter();
const invoicesStore = useInvoicesStore();

const invoice = ref(null);
const projects = ref([]);
const freelancers = ref([]);
const clients = ref([]);

onMounted(async () => {
  const [projectsRes, freelancersRes, clientsRes] = await Promise.all([
    api.get("/projects"),
    api.get("/freelancers"),
    api.get("/clients"),
  ]);

  projects.value = projectsRes.data;
  freelancers.value = freelancersRes.data;
  clients.value = clientsRes.data;
});

async function handleCreate(data) {
  await invoicesStore.createInvoice(data);

  // ✅ Only navigate if no errors
  if (!invoicesStore.error && Object.keys(invoicesStore.errors).length === 0) {
    router.push("/invoices");
  }
}
</script>
