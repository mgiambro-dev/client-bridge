<template>
  <div class="max-w-2xl mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-xl font-bold mb-4">
      {{ isView ? "View Invoice" : isEdit ? "Edit Invoice" : "Create Invoice" }}
    </h1>

    <div v-if="!invoiceLoaded" class="text-center text-gray-500">
      Loading invoice...
    </div>

    <form v-else @submit.prevent="handleSubmit" class="space-y-4">
      <!-- Project -->
      <div>
        <label class="block text-sm font-medium mb-1">Project</label>
        <select v-model="form.project_id" :disabled="isView"
                class="w-full border rounded px-3 py-2">
          <option disabled value="">Select a project</option>
          <option v-for="p in projects" :key="p.id" :value="p.id">{{ p.name }}</option>
        </select>
        <p v-if="errors.project_id" class="text-red-500 text-sm">{{ errors.project_id }}</p>
      </div>

      <!-- Freelancer -->
      <div>
        <label class="block text-sm font-medium mb-1">Freelancer</label>
        <select v-model="form.freelancer_id" :disabled="isView || userRole==='client'"
                class="w-full border rounded px-3 py-2">
          <option disabled value="">Select a freelancer</option>
          <option v-for="f in freelancers" :key="f.id" :value="f.id">{{ f.name || f.email }}</option>
        </select>
        <p v-if="errors.freelancer_id" class="text-red-500 text-sm">{{ errors.freelancer_id }}</p>
      </div>

      <!-- Client -->
      <div>
        <label class="block text-sm font-medium mb-1">Client</label>
        <select v-model="form.client_id" :disabled="isView || userRole==='freelancer'"
                class="w-full border rounded px-3 py-2">
          <option disabled value="">Select a client</option>
          <option v-for="c in clients" :key="c.id" :value="c.id">{{ c.name || c.email }}</option>
        </select>
        <p v-if="errors.client_id" class="text-red-500 text-sm">{{ errors.client_id }}</p>
      </div>

      <!-- Due Date -->
      <div>
        <label class="block text-sm font-medium mb-1">Due Date</label>
        <input type="date" v-model="form.due_date" :disabled="isView"
               class="w-full border rounded px-3 py-2" />
        <p v-if="errors.due_date" class="text-red-500 text-sm">{{ errors.due_date }}</p>
      </div>

      <!-- Status -->
      <div>
        <label class="block text-sm font-medium mb-1">Status</label>
        <select v-model="form.status" :disabled="isView" class="w-full border rounded px-3 py-2">
          <option value="unpaid">Unpaid</option>
          <option value="paid">Paid</option>
          <option value="overdue">Overdue</option>
        </select>
      </div>

      <!-- Line Items -->
      <div>
        <h3 class="font-semibold mb-2">Line Items</h3>
        <table class="w-full border">
          <thead>
            <tr class="bg-gray-100">
              <th class="p-2 text-left">Qty</th>
              <th class="p-2 text-left">Description</th>
              <th class="p-2 text-left">Unit Price</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(item, index) in form.line_items" :key="index">
              <td class="p-2">
                <input type="number" min="1" v-model.number="item.quantity"
                       :disabled="isView"
                       class="w-full border rounded px-2 py-1"/>
                <p v-if="errors[`line_items.${index}.quantity`]" class="text-red-500 text-sm">
                  {{ errors[`line_items.${index}.quantity`] }}
                </p>
              </td>
              <td class="p-2">
                <input type="text" v-model="item.description" :disabled="isView"
                       class="w-full border rounded px-2 py-1"/>
                <p v-if="errors[`line_items.${index}.description`]" class="text-red-500 text-sm">
                  {{ errors[`line_items.${index}.description`] }}
                </p>
              </td>
              <td class="p-2">
                <input type="number" step="0.01" v-model.number="item.unit_price" :disabled="isView"
                       class="w-full border rounded px-2 py-1"/>
                <p v-if="errors[`line_items.${index}.unit_price`]" class="text-red-500 text-sm">
                  {{ errors[`line_items.${index}.unit_price`] }}
                </p>
              </td>
              <td class="p-2 text-center">
                <button type="button" @click="removeLineItem(index)"
                        class="text-red-500 hover:underline"
                        v-if="form.line_items.length>1 && !isView">Remove</button>
              </td>
            </tr>
          </tbody>
        </table>
        <button type="button" @click="addLineItem"
                class="mt-2 text-blue-500 hover:underline"
                v-if="!isView">+ Add Line Item</button>

        <div class="mt-4 font-bold">Total: {{ totalAmount.toFixed(2) }}</div>
      </div>

      <p v-if="error" class="text-red-600">{{ error }}</p>

      <button v-if="!isView" type="submit"
              class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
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
  line_items: [{ quantity: 1, description: "", unit_price: 0 }]
});

const projects = ref([]);
const freelancers = ref([]);
const clients = ref([]);

const errors = reactive({});
const error = ref("");
const invoiceLoaded = ref(false);

const isEdit = computed(() => route.name === "invoices.edit");
const isView = computed(() => route.name === "invoices.view");
const userRole = computed(() => authStore.user?.role || "");

const totalAmount = computed(() =>
  form.line_items.reduce((sum, i) => sum + (i.quantity || 0) * (i.unit_price || 0), 0)
);

// Auto-fill freelancer & client when project changes
watch(() => form.project_id, async (projectId) => {
  if (!projectId) return;
  try {
    const res = await api.get(`/projects/${projectId}`);
    form.freelancer_id = res.data.freelancer_id;
    form.client_id = res.data.client_id;
  } catch (err) {
    console.error("Failed to fetch project:", err);
  }
});

function addLineItem() {
  form.line_items.push({ quantity: 1, description: "", unit_price: 0 });
}

function removeLineItem(index) {
  form.line_items.splice(index, 1);
}

function validate() {
  Object.keys(errors).forEach(k => delete errors[k]);
  let valid = true;

  if (!form.project_id) { errors.project_id = "Project is required"; valid = false; }
  if (!form.client_id) { errors.client_id = "Client is required"; valid = false; }
  if (!form.freelancer_id) { errors.freelancer_id = "Freelancer is required"; valid = false; }
  if (!form.due_date) { errors.due_date = "Due date is required"; valid = false; }

  form.line_items.forEach((item, i) => {
    if (!item.description) { errors[`line_items.${i}.description`] = "Description required"; valid = false; }
    if (!item.quantity || item.quantity < 1) { errors[`line_items.${i}.quantity`] = "Quantity must be >= 1"; valid = false; }
    if (item.unit_price === null || item.unit_price < 0) { errors[`line_items.${i}.unit_price`] = "Unit price must be >= 0"; valid = false; }
  });

  return valid;
}

async function handleSubmit() {
  if (!validate()) return;

  try {
    if (isEdit.value) {
      await invoicesStore.updateInvoice(route.params.id, form);
      router.push("/invoices");
    } else {
      await invoicesStore.createInvoice(form);
      router.push("/invoices");
    }
  } catch (err) {
    console.error(err);
    error.value = "Failed to save invoice. Please try again.";
  }
}

onMounted(async () => {
  try {
    const [projectsRes, freelancersRes, clientsRes] = await Promise.all([
      api.get("/projects"),
      api.get("/freelancers"),
      api.get("/clients")
    ]);
    projects.value = projectsRes.data;
    freelancers.value = freelancersRes.data;
    clients.value = clientsRes.data;

    if (isEdit.value || isView.value) {
      const res = await api.get(`/invoices/${route.params.id}`);
      Object.assign(form, res.data);
    }
  } catch (err) {
    console.error("Failed to load data:", err);
    alert("Failed to load invoice data.");
    if (isEdit.value || isView.value) router.push("/invoices");
  } finally {
    invoiceLoaded.value = true;
  }
});
</script>
