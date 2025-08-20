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
      :user-role="authUserRole"
      @create-invoice="handleCreate"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router";
import InvoiceForm from "../components/InvoiceForm.vue";
import { useInvoicesStore } from "../stores/invoices";
import { useAuthStore } from "../stores/auth";
import api from "../api/axios";

const invoicesStore = useInvoicesStore();
const authStore = useAuthStore();
const router = useRouter();

const invoice = ref(null);
const projects = ref([]);
const freelancers = ref([]);
const clients = ref([]);
const authUserRole = ref(authStore.user?.role || "");

onMounted(async () => {
  try {
    const user = authStore.user;

    // Projects
    if (user.role === "admin") {
      const projectsRes = await api.get("/projects");
      projects.value = projectsRes.data;
    } else if (user.role === "client") {
      const projectsRes = await api.get(`/projects/client/${user.id}`);
      projects.value = projectsRes.data;
    } else if (user.role === "freelancer") {
      const projectsRes = await api.get(`/projects/freelancer/${user.id}`);
      projects.value = projectsRes.data;
    }

    // Clients
    if (user.role === "admin") {
      const clientsRes = await api.get("/clients");
      clients.value = clientsRes.data;
    } else if (user.role === "client") {
      clients.value = [user];
    }

    // Freelancers
    if (user.role === "admin") {
      const freelancersRes = await api.get("/freelancers");
      freelancers.value = freelancersRes.data;
    } else if (user.role === "freelancer") {
      freelancers.value = [user];
    }

    // Clients do not fetch freelancers
  } catch (err) {
    console.error("Failed to load projects/clients/freelancers", err);
  }
});

async function handleCreate(data) {
  alert('1');
  await invoicesStore.createInvoice(data);

  if (!invoicesStore.error && Object.keys(invoicesStore.errors).length === 0) {
    router.push({ name: "invoices.list" });
  }
}
</script>
