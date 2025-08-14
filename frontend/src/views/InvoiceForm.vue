<template>
  <div class="max-w-lg mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-xl font-bold mb-4">
      {{ isView ? "View Invoice" : isEdit ? "Edit Invoice" : "Create Invoice" }}
    </h1>

    <form @submit.prevent="handleSubmit" class="space-y-4">
      <!-- Project dropdown -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Project</label>
        <select
          v-model="form.project_id"
          :disabled="isView"
          class="w-full border rounded px-3 py-2"
        >
          <option disabled value="">Select a project</option>
          <option v-for="p in projects" :key="p.id" :value="p.id">
            {{ p.name }}
          </option>
        </select>
        <p
          v-if="storeFieldErrors('project_id').length"
          class="text-red-500 text-sm mt-1"
        >
          {{ storeFieldErrors("project_id")[0] }}
        </p>
      </div>

      <!-- Freelancer dropdown -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Freelancer</label>

        <div v-if="userRole === 'client'">
          <label class="block text-sm font-medium mb-1">Freelancer</label>
          <select
            v-model="form.freelancer_id"
            disabled
            class="w-full border rounded px-3 py-2"
          >
            <option v-for="f in freelancers" :key="f.id" :value="f.id">
              {{ f.name || f.email }}
            </option>
          </select>
        </div>
        <div v-else>
          <select
            v-model="form.freelancer_id"
            :disabled="isView"
            class="w-full border rounded px-3 py-2"
          >
            <option disabled value="">Select a freelancer</option>
            <option v-for="f in freelancers" :key="f.id" :value="f.id">
              {{ f.name || f.email }}
            </option>
          </select>
        </div>
        <p
          v-if="storeFieldErrors('freelancer_id').length"
          class="text-red-500 text-sm mt-1"
        >
          {{ storeFieldErrors("freelancer_id")[0] }}
        </p>
      </div>

      <!-- Client dropdown -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Client</label>
        <div v-if="userRole === 'freelancer'">
          <label class="block text-sm font-medium mb-1">Client</label>
          <select
            v-model="form.client_id"
            disabled
            class="w-full border rounded px-3 py-2"
          >
            <option v-for="c in clients" :key="c.id" :value="c.id">
              {{ c.name || c.email }}
            </option>
          </select>
        </div>
        <div v-else>
          <select
            v-model="form.client_id"
            :disabled="isView"
            class="w-full border rounded px-3 py-2"
          >
            <option disabled value="">Select a client</option>
            <option v-for="c in clients" :key="c.id" :value="c.id">
              {{ c.name || c.email }}
            </option>
          </select>
        </div>

        <p
          v-if="storeFieldErrors('client_id').length"
          class="text-red-500 text-sm mt-1"
        >
          {{ storeFieldErrors("client_id")[0] }}
        </p>
      </div>

      <!-- Due Date -->
      <div>
        <label class="block text-sm font-medium">Due Date</label>
        <input
          v-model="form.due_date"
          type="date"
          :disabled="isView"
          class="mt-1 block w-full border rounded-md shadow-sm px-3 py-2"
        />
        <p
          v-if="storeFieldErrors('due_date').length"
          class="text-red-600 text-sm"
        >
          {{ storeFieldErrors("due_date")[0] }}
        </p>
      </div>

      <!-- Status -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Status</label>
        <select
          v-model="form.status"
          :disabled="isView"
          class="w-full border rounded px-3 py-2"
        >
          <option value="unpaid">Unpaid</option>
          <option value="paid">Paid</option>
          <option value="overdue">Overdue</option>
        </select>
      </div>

      <!-- Line Items -->
      <div class="mt-6">
        <h3 class="font-semibold mb-2">Line Items</h3>
        <table class="w-full border">
          <thead>
            <tr class="bg-gray-100">
              <th class="p-2 text-left">Quantity</th>
              <th class="p-2 text-left">Description</th>
              <th class="p-2 text-left">Amount</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(item, index) in form.line_items" :key="index">
              <td class="p-2">
                <input
                  v-model.number="item.quantity"
                  type="number"
                  min="1"
                  class="w-full border rounded px-2 py-1"
                />
                <p
                  v-if="
                    storeFieldErrors(`line_items.${index}.quantity`)?.length
                  "
                  class="text-red-500 text-sm"
                >
                  {{ storeFieldErrors(`line_items.${index}.quantity`)[0] }}
                </p>
              </td>
              <td class="p-2">
                <input
                  v-model="item.description"
                  type="text"
                  :disabled="isView"
                  class="w-full border rounded px-2 py-1"
                />
                <p
                  v-if="
                    storeFieldErrors(`line_items.${index}.description`).length
                  "
                  class="text-red-500 text-sm"
                >
                  {{ storeFieldErrors(`line_items.${index}.description`)[0] }}
                </p>
              </td>
              <td class="p-2">
                <input
                  v-model.number="item.unit_price"
                  type="number"
                  step="0.01"
                  :disabled="isView"
                  class="w-full border rounded px-2 py-1"
                />
                <p
                  v-if="
                    storeFieldErrors(`line_items.${index}.unit_price`).length
                  "
                  class="text-red-500 text-sm"
                >
                  {{ storeFieldErrors(`line_items.${index}.unit_price`)[0] }}
                </p>
              </td>
              <td class="p-2 text-center">
                <button
                  type="button"
                  @click="removeLineItem(index)"
                  class="text-red-500 hover:underline"
                  v-if="form.line_items.length > 1 && !isView"
                >
                  Remove
                </button>
              </td>
            </tr>
          </tbody>
        </table>

        <button
          type="button"
          class="mt-2 text-blue-500 hover:underline"
          @click="addLineItem"
          v-if="!isView"
        >
          + Add Line Item
        </button>

        <div class="mt-4 font-bold">Total: {{ totalAmount.toFixed(2) }}</div>
      </div>

      <!-- General error -->
      <p v-if="error" class="text-sm text-red-600">{{ error }}</p>

      <!-- Submit button -->
      <button
        v-if="!isView"
        type="submit"
        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
      >
        {{ isEdit ? "Update Invoice" : "Create Invoice" }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { reactive, ref, computed, onMounted, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useInvoicesStore } from "../stores/invoices";
import { useAuthStore } from "../stores/auth";
import api from "../api/axios";

const route = useRoute();
const router = useRouter();
const invoicesStore = useInvoicesStore();
const authStore = useAuthStore();

const form = reactive({
  project_id: "",
  freelancer_id: "",
  client_id: "",
  due_date: "",
  status: "unpaid",
  line_items: [{ quantity: 1, description: "", unit_price: 0 }],
});

const projects = ref([]);
const freelancers = ref([]);
const clients = ref([]);

const isEdit = computed(() => route.name === "invoices.edit");
const isView = computed(() => route.name === "invoices.view");
const userRole = computed(() => authStore.user?.role || "");

const error = computed(() => invoicesStore.error);
const storeFieldErrors = (field) => invoicesStore.fieldErrors(field);

const totalAmount = computed(() =>
  form.line_items.reduce(
    (sum, item) => sum + (item.unit_price || 0) * (item.quantity || 1),
    0
  )
);

onMounted(async () => {
  // Load dropdowns
  const [projectsRes, freelancersRes, clientsRes] = await Promise.all([
    api.get("/projects"),
    api.get("/freelancers"),
    api.get("/clients"),
  ]);
  projects.value = projectsRes.data;
  freelancers.value = freelancersRes.data;
  clients.value = clientsRes.data;

  if (userRole.value === "freelancer") {
    form.freelancer_id = authStore.user.id;
  }
  if (userRole.value === "client") {
    form.client_id = authStore.user.id;
  }

  if (isEdit.value || isView.value) {
    await invoicesStore.fetchInvoice(route.params.id);
    const inv = invoicesStore.currentInvoice;
    if (inv) {
      form.project_id = inv.project_id;
      form.freelancer_id = inv.freelancer_id;
      form.client_id = inv.client_id;
      form.due_date = inv.due_date;
      form.status = inv.status;

      if (inv.line_items && inv.line_items.length) {
        form.line_items.splice(
          0,
          form.line_items.length,
          ...inv.line_items.map((li) => ({ ...li }))
        );
      } else {
        form.line_items.splice(0, form.line_items.length, {
          description: "",
          quantity: 0,
          unit_price: 0,
        });
      }
    }
  }
});

// Auto-fill freelancer & client when project changes
watch(
  () => form.project_id,
  async (newProjectId) => {
    if (!newProjectId || isView.value) return;
    const res = await api.get(`/projects/${newProjectId}`);
    const project = res.data;
    form.freelancer_id = project.freelancer_id;
    form.client_id = project.client_id;
  }
);

function addLineItem() {
  form.line_items.push({ quantity: 0, description: "", amount: 0 });
}

function removeLineItem(index) {
  form.line_items.splice(index, 1);
}

async function handleSubmit() {
  if (isEdit.value) {
    form.amount = totalAmount.value;
    await invoicesStore.updateInvoice(route.params.id, form);
  } else {
    form.amount = totalAmount.value;
    await invoicesStore.createInvoice(form);
  }

  if (!invoicesStore.error && Object.keys(invoicesStore.errors).length === 0) {
    router.push("/invoices");
  }
}
</script>
