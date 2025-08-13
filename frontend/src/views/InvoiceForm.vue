<template>
  <div class="max-w-lg mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-xl font-bold mb-4">
      {{ isEdit ? "Edit Invoice" : "Create Invoice" }}
    </h1>

    <form @submit.prevent="handleSubmit" class="space-y-4">
      <!-- Project dropdown -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Project</label>
        <select
          v-model="form.project_id"
          class="w-full border rounded px-3 py-2"
        >
          <option disabled value="">Select a project</option>
          <option v-for="p in projects" :key="p.id" :value="p.id">
            {{ p.name }}
          </option>
        </select>
        <p v-if="errors.project_id" class="text-red-500 text-sm mt-1">
          {{ errors.project_id[0] }}
        </p>
      </div>

      <!-- Freelancer dropdown -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Freelancer</label>
        <select
          v-model="form.freelancer_id"
          class="w-full border rounded px-3 py-2"
        >
          <option disabled value="">Select a freelancer</option>
          <option v-for="f in freelancers" :key="f.id" :value="f.id">
            {{ f.name || f.email }}
          </option>
        </select>
        <p v-if="errors.freelancer_id" class="text-red-500 text-sm mt-1">
          {{ errors.freelancer_id[0] }}
        </p>
      </div>

      <!-- Client dropdown -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Client</label>
        <select
          v-model="form.client_id"
          class="w-full border rounded px-3 py-2"
        >
          <option disabled value="">Select a client</option>
          <option v-for="c in clients" :key="c.id" :value="c.id">
            {{ c.name || c.email }}
          </option>
        </select>
        <p v-if="errors.client_id" class="text-red-500 text-sm mt-1">
          {{ errors.client_id[0] }}
        </p>
      </div>

      <!-- Due Date -->
      <div>
        <label class="block text-sm font-medium">Due Date</label>
        <input
          v-model="form.due_date"
          type="date"
          class="mt-1 block w-full border rounded-md shadow-sm px-3 py-2"
        />
        <p v-if="errors.due_date" class="text-red-600 text-sm">
          {{ errors.due_date[0] }}
        </p>
      </div>

      <!-- Status -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Status</label>
        <select v-model="form.status" class="w-full border rounded px-3 py-2">
          <option value="unpaid">Unpaid</option>
          <option value="paid">Paid</option>
          <option value="overdue">Overdue</option>
        </select>
      </div>

      <!-- Amount -->
      <div>
        <label class="block text-sm font-medium">Amount</label>
        <input
          v-model="form.amount"
          type="number"
          step="0.01"
          class="mt-1 block w-full border rounded-md shadow-sm px-3 py-2"
        />
        <p v-if="errors.amount" class="text-red-600 text-sm">
          {{ errors.amount[0] }}
        </p>
      </div>

      <!-- General error -->
      <p v-if="error" class="text-sm text-red-600">{{ error }}</p>

      <button
        type="submit"
        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
      >
        {{ isEdit ? "Update Invoice" : "Create Invoice" }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { reactive, computed, onMounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useInvoicesStore } from "../stores/invoices";
import api from "../api/axios";

const invoicesStore = useInvoicesStore();
const route = useRoute();
const router = useRouter();

const form = reactive({
  project_id: "",
  freelancer_id: "",
  client_id: "",
  due_date: "",
  amount: "",
});

const projects = ref([]);
const freelancers = ref([]);
const clients = ref([]);

const error = computed(() => invoicesStore.error);
const errors = computed(() => invoicesStore.errors);

const isEdit = computed(() => !!route.params.id);

// When a project is selected, auto-fill freelancer & client
watch(
  () => form.project_id,
  async (newProjectId) => {
    if (!newProjectId) return;
    const res = await api.get(`/projects/${newProjectId}`);
    const project = res.data;
    form.freelancer_id = project.freelancer_id;
    form.client_id = project.client_id;
  }
);

onMounted(async () => {
  // Load dropdown lists
  const projectsRes = await api.get("/projects");
  projects.value = projectsRes.data;

  const freelancersRes = await api.get("/freelancers");
  freelancers.value = freelancersRes.data;

  const clientsRes = await api.get("/clients");
  clients.value = clientsRes.data;

  if (isEdit.value) {
    await invoicesStore.fetchInvoice(route.params.id);
    const inv = invoicesStore.currentInvoice;
    if (inv) {
      form.project_id = inv.project_id;
      form.freelancer_id = inv.freelancer_id;
      form.client_id = inv.client_id;
      form.due_date = inv.due_date;
      form.amount = inv.amount;
    }
  }
});

async function handleSubmit() {
  if (isEdit.value) {
    await invoicesStore.updateInvoice(route.params.id, form);
  } else {
    await invoicesStore.createInvoice(form);
  }

  if (!invoicesStore.error && Object.keys(invoicesStore.errors).length === 0) {
    router.push("/invoices");
  }
}
</script>
