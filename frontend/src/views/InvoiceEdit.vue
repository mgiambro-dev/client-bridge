<template>
  <div class="max-w-2xl mx-auto p-6">
    <h1 class="text-xl font-bold mb-4">Edit Invoice</h1>

    <!-- Loading / Not found -->
    <div v-if="invoicesStore.loading" class="text-gray-500">
      Loading invoice...
    </div>
    <div v-else-if="invoicesStore.error" class="text-red-600">
      {{ invoicesStore.error }}
    </div>
    <div v-else-if="!invoice">
      <p class="text-gray-500">Invoice not found.</p>
    </div>

    <!-- Invoice Form -->
    <InvoiceForm
      v-else
      :projects="projects"
      :freelancers="freelancers"
      :clients="clients"
      :invoice="invoice"
      mode="edit"
      @update-invoice="handleUpdate"
    />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import InvoiceForm from "../components/InvoiceForm.vue";
import { useInvoicesStore } from "../stores/invoices";
import { useProjectsStore } from "../stores/projects";
import api from "../api/axios";
import { useAuthStore } from "../stores/auth";

const route = useRoute();
const router = useRouter();
const invoicesStore = useInvoicesStore();
const projectsStore = useProjectsStore();
const authStore = useAuthStore();

const invoice = computed(() => invoicesStore.currentInvoice);
const projects = computed(() => projectsStore.projects);

const freelancers = ref([]);
const clients = ref([]);

onMounted(async () => {
  await invoicesStore.fetchInvoice(route.params.id);
  const projectsRes = await projectsStore.fetchProjects();

  try {
    const user = authStore.user;
    // Clients
    if (user.role === "admin" || user.role === "freelancer") {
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
  } catch (err) {
    console.error("Failed to load projects/clients/freelancers", err);
  }
});

async function handleUpdate(data) {
  await invoicesStore.updateInvoice(route.params.id, data);

  if (!invoicesStore.error && Object.keys(invoicesStore.errors).length === 0) {
    router.push({ name: "invoices.list" });
  }
}
</script>
