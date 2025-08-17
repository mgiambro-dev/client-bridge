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
        <p v-if="errors.project_id" class="text-red-500 text-sm mt-1">
          {{ errors.project_id }}
        </p>
      </div>

      <!-- Freelancer dropdown -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Freelancer</label>
        <select
          v-model="form.freelancer_id"
          :disabled="isView || userRole === 'client'"
          class="w-full border rounded px-3 py-2"
        >
          <option disabled value="">Select a freelancer</option>
          <option v-for="f in freelancers" :key="f.id" :value="f.id">
            {{ f.name || f.email }}
          </option>
        </select>
        <p v-if="errors.freelancer_id" class="text-red-500 text-sm mt-1">
          {{ errors.freelancer_id }}
        </p>
      </div>

      <!-- Client dropdown -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Client</label>
        <select
          v-model="form.client_id"
          :disabled="isView || userRole === 'freelancer'"
          class="w-full border rounded px-3 py-2"
        >
          <option disabled value="">Select a client</option>
          <option v-for="c in clients" :key="c.id" :value="c.id">
            {{ c.name || c.email }}
          </option>
        </select>
        <p v-if="errors.client_id" class="text-red-500 text-sm mt-1">
          {{ errors.client_id }}
        </p>
      </div>

      <!-- Due Date -->
      <div class="mb-4">
        <label class="block text-sm font-medium">Due Date</label>
        <input
          v-model="form.due_date"
          type="date"
          :disabled="isView"
          class="mt-1 block w-full border rounded-md shadow-sm px-3 py-2"
        />
        <p v-if="errors.due_date" class="text-red-600 text-sm mt-1">
          {{ errors.due_date }}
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
              <th class="p-2 text-left">Unit Price</th>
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
                <p v-if="errors[`line_items.${index}.quantity`]" class="text-red-500 text-sm">
                  {{ errors[`line_items.${index}.quantity`] }}
                </p>
              </td>
              <td class="p-2">
                <input
                  v-model="item.description"
                  type="text"
                  :disabled="isView"
                  class="w-full border rounded px-2 py-1"
                />
                <p v-if="errors[`line_items.${index}.description`]" class="text-red-500 text-sm">
                  {{ errors[`line_items.${index}.description`] }}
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
                <p v-if="errors[`line_items.${index}.unit_price`]" class="text-red-500 text-sm">
                  {{ errors[`line_items.${index}.unit_price`] }}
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
      <p v-if="generalError" class="text-sm text-red-600 mt-2">{{ generalError }}</p>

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
import { reactive, ref, computed, watch, onMounted } from "vue";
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

const errors = reactive({});
const generalError = ref("");

const projects = ref([]);
const freelancers = ref([]);
const clients = ref([]);

const isEdit = computed(() => route.name === "invoices.edit");
const isView = computed(() => route.name === "invoices.view");
const userRole = computed(() => authStore.user?.role || "");

const totalAmount = computed(() =>
  form.line_items.reduce(
    (sum, item) => sum + (item.unit_price || 0) * (item.quantity || 1),
    0
  )
);

onMounted(async () => {
  const [projectsRes, freelancersRes, clientsRes] = await Promise.all([
    api.get("/projects"),
    api.get("/freelancers"),
    api.get("/clients"),
  ]);

  projects.value = projectsRes.data;
  freelancers.value = freelancersRes.data;
  clients.value = clientsRes.data;

  if (userRole.value === "freelancer") form.freelancer_id = authStore.user.id;
  if (userRole.value === "client") form.client_id = authStore.user.id;

  if (isEdit.value || isView.value) {
    await invoicesStore.fetchInvoice(route.params.id);
    const inv = invoicesStore.currentInvoice;
    if (inv) {
      form.project_id = inv.project_id;
      form.freelancer_id = inv.freelancer_id;
      form.client_id = inv.client_id;
      form.due_date = inv.due_date;
      form.status = inv.status;
      form.line_items.splice(0, form.line_items.length, ...inv.line_items.map((li) => ({ ...li })));
    }
  }
});

// Auto-fill freelancer & client when project changes
watch(
  () => form.project_id,
  (projectId) => {
    const project = projects.value.find((p) => p.id === projectId);
    if (project) {
      form.client_id = project.client_id;
      form.freelancer_id = project.freelancer_id;
    } else {
      form.client_id = "";
      form.freelancer_id = "";
    }
  }
);

function addLineItem() {
  form.line_items.push({ quantity: 1, description: "", unit_price: 0 });
}

function removeLineItem(index) {
  form.line_items.splice(index, 1);
}

function validate() {
  Object.keys(errors).forEach((k) => (errors[k] = "")); // reset errors
  let valid = true;

  if (!form.project_id) {
    errors.project_id = "Project is required";
    valid = false;
  }
  if (!form.freelancer_id) {
    errors.freelancer_id = "Freelancer is required";
    valid = false;
  }
  if (!form.client_id) {
    errors.client_id = "Client is required";
    valid = false;
  }
  if (!form.due_date) {
    errors.due_date = "Due date is required";
    valid = false;
  } else if (new Date(form.due_date) < new Date()) {
    errors.due_date = "Due date cannot be in the past";
    valid = false;
  }

  form.line_items.forEach((item, idx) => {
    if (!item.description) {
      errors[`line_items.${idx}.description`] = "Description required";
      valid = false;
    }
    if (!item.quantity || item.quantity <= 0) {
      errors[`line_items.${idx}.quantity`] = "Quantity must be greater than 0";
      valid = false;
    }
    if (item.unit_price < 0) {
      errors[`line_items.${idx}.unit_price`] = "Unit price cannot be negative";
      valid = false;
    }
  });

  return valid;
}

async function handleSubmit() {
  generalError.value = "";
  if (!validate()) return;

  try {
    if (isEdit.value) {
      await invoicesStore.updateInvoice(route.params.id, form);
    } else {
      await invoicesStore.createInvoice(form);
    }
    router.push({ name: "invoices.list" });
  } catch (err) {
    generalError.value = "Failed to save invoice. Please try again.";
  }
}
</script>
