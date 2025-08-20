<template>
  <div class="max-w-2xl mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-xl font-bold mb-4">
      {{ isView ? "View Invoice" : isEdit ? "Edit Invoice" : "Create Invoice" }}
    </h1>

    <form @submit.prevent="handleSubmit" class="space-y-4">
      <!-- Project -->
      <div>
        <label class="block text-sm font-medium mb-1">Project</label>
        <div v-if="isView" class="p-2 border rounded bg-gray-50">
          {{ projectName }}
        </div>
        <select
          v-else
          v-model="form.project_id"
          class="w-full border rounded px-3 py-2"
        >
          <option disabled value="">Select a project</option>
          <option v-for="p in props.projects" :key="p.id" :value="p.id">
            {{ p.name }}
          </option>
        </select>
        <p v-if="errors.project_id" class="text-red-500 text-sm">
          {{ errors.project_id }}
        </p>
      </div>

      <!-- Freelancer -->
      <div>
        <label class="block text-sm font-medium mb-1">Freelancer</label>
        <div
          v-if="isView"
          class="p-2 border rounded bg-gray-50"
        >
          {{ freelancerName }}
        </div>
        <select
          v-else
          v-model="form.freelancer_id"
          class="w-full border rounded px-3 py-2"
        >
          <option disabled value="">Select a freelancer</option>
          <option v-for="f in props.freelancers" :key="f.id" :value="f.id">
            {{ f.name || f.email }}
          </option>
        </select>
        <p v-if="errors.freelancer_id" class="text-red-500 text-sm">
          {{ errors.freelancer_id }}
        </p>
      </div>

      <!-- Client -->
      <div>
        <label class="block text-sm font-medium mb-1">Client</label>
        <div
          v-if="isView"
          class="p-2 border rounded bg-gray-50"
        >
          {{ clientName }}
        </div>
        <select
          v-else
          v-model="form.client_id"
          class="w-full border rounded px-3 py-2"
        >
          <option disabled value="">Select a client</option>
          <option v-for="c in props.clients" :key="c.id" :value="c.id">
            {{ c.name || c.email }}
          </option>
        </select>
        <p v-if="errors.client_id" class="text-red-500 text-sm">
          {{ errors.client_id }}
        </p>
      </div>

      <!-- Due Date -->
      <div>
        <label class="block text-sm font-medium mb-1">Due Date</label>
        <input
          type="date"
          v-model="form.due_date"
          :disabled="isView"
          class="w-full border rounded px-3 py-2"
        />
        <p v-if="errors.due_date" class="text-red-500 text-sm">
          {{ errors.due_date }}
        </p>
      </div>

      <!-- Status -->
      <div>
        <label class="block text-sm font-medium mb-1">Status</label>

        <!-- When viewing an invoice -->
        <div v-if="isView">
          <span
            :class="{
              'px-2 py-1 rounded text-white text-sm': true,
              'bg-green-600': form.status === 'paid',
              'bg-yellow-500': form.status === 'unpaid',
              'bg-red-600': form.status === 'overdue',
            }"
          >
            {{ form.status }}
          </span>
        </div>

        <!-- When creating/editing -->
        <select
          v-else
          v-model="form.status"
          class="w-full border rounded px-3 py-2"
        >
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
                <input
                  type="number"
                  min="1"
                  v-model.number="item.quantity"
                  :disabled="isView"
                  class="w-full border rounded px-2 py-1"
                />
                <p
                  v-if="errors[`line_items.${index}.quantity`]"
                  class="text-red-500 text-sm"
                >
                  {{ errors[`line_items.${index}.quantity`] }}
                </p>
              </td>
              <td class="p-2">
                <input
                  type="text"
                  v-model="item.description"
                  :disabled="isView"
                  class="w-full border rounded px-2 py-1"
                />
                <p
                  v-if="errors[`line_items.${index}.description`]"
                  class="text-red-500 text-sm"
                >
                  {{ errors[`line_items.${index}.description`] }}
                </p>
              </td>
              <td class="p-2">
                <input
                  type="number"
                  step="0.01"
                  v-model.number="item.unit_price"
                  :disabled="isView"
                  class="w-full border rounded px-2 py-1"
                />
                <p
                  v-if="errors[`line_items.${index}.unit_price`]"
                  class="text-red-500 text-sm"
                >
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
          @click="addLineItem"
          class="mt-2 text-blue-500 hover:underline"
          v-if="!isView"
        >
          + Add Line Item
        </button>

        <div class="mt-4 font-bold">Total: {{ totalAmount.toFixed(2) }}</div>
      </div>

      <p v-if="error" class="text-red-600">{{ error }}</p>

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
import { reactive, ref, computed, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
//import { useInvoicesStore } from "../stores/invoices";
import { useAuthStore } from "../stores/auth";
import api from "../api/axios";

const route = useRoute();
const router = useRouter();
//const invoicesStore = useInvoicesStore();
const authStore = useAuthStore();

const props = defineProps({
  invoice: Object,
  mode: { type: String, default: "create" },
  projects: { type: Array, default: () => [] },
  freelancers: { type: Array, default: () => [] },
  clients: { type: Array, default: () => [] },
  errors: { type: Object, default: () => ({}) },
  error: { type: String, default: "" },
  userRole: { type: String, default: "" },
});

// Reactive form
const form = reactive({
  id: props.invoice?.id || null,
  project_id: props.invoice?.project_id || "",
  client_id: props.invoice?.client_id || "",
  freelancer_id: props.invoice?.freelancer_id || "",
  due_date: props.invoice?.due_date || "",
  status: props.invoice?.status || "unpaid",
  line_items: props.invoice?.line_items?.length
    ? props.invoice.line_items.map((item) => ({
        id: item.id,
        description: item.description,
        quantity: item.quantity,
        unit_price: item.unit_price,
      }))
    : [{ description: "", quantity: 1, unit_price: 0 }],
});

const errors = reactive({});
const error = ref("");

const isEdit = computed(() => route.name === "invoices.edit");
const isView = computed(() => route.name === "invoices.view");
const userRole = computed(() => authStore.user?.role || "");
const emit = defineEmits(["create-invoice", "update-invoice"]);

// Computed names for view mode
const projectName = computed(() => {
  const project = props.projects.find((p) => p.id === form.project_id);
  return project ? project.name : props.invoice?.project?.name || "—";
});
const clientName = computed(() => {
  const client = props.clients.find((c) => c.id === form.client_id);
  return client
    ? client.name || client.email
    : props.invoice?.client?.name || "—";
});
const freelancerName = computed(() => {
  const freelancer = props.freelancers.find((f) => f.id === form.freelancer_id);
  return freelancer
    ? freelancer.name || freelancer.email
    : props.invoice?.freelancer?.name || "—";
});

const totalAmount = computed(() =>
  form.line_items.reduce(
    (sum, i) => sum + (i.quantity || 0) * (i.unit_price || 0),
    0
  )
);

// Auto-select freelancer if logged in user is a freelancer with only 1 available freelancer
watch(
  () => props.freelancers,
  (newFreelancers) => {
    if (
      props.userRole === "freelancer" &&
      newFreelancers.length === 1 &&
      !form.freelancer_id
    ) {
      form.freelancer_id = newFreelancers[0].id;
    }
  },
  { immediate: true }
);

// Auto-fill freelancer + client when project changes
watch(
  () => form.project_id,
  async (projectId) => {
    if (!projectId) return;
    try {
      const res = await api.get(`/projects/${projectId}`);
      form.freelancer_id = res.data.freelancer_id;
      form.client_id = res.data.client_id;

      if (userRole.value === "freelancer" && res.data.client) {
        const exists = props.clients.some(
          (c) => c.id === res.data.client_id
        );
       if (!exists) props.clients.push(res.data.client);
      }

    } catch (err) {
      console.error("Failed to fetch project:", err);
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
  Object.keys(errors).forEach((k) => delete errors[k]);
  let valid = true;

  if (!form.project_id) {
    errors.project_id = "Project is required";
    valid = false;
  }
  if (!form.due_date) {
    errors.due_date = "Due date is required";
    valid = false;
  }
  if (userRole.value === "admin") {
    if (!form.client_id) {
      errors.client_id = "Client is required";
      valid = false;
    }
    if (!form.freelancer_id) {
      errors.freelancer_id = "Freelancer is required";
      valid = false;
    }
  }

  form.line_items.forEach((item, i) => {
    if (!item.description) {
      errors[`line_items.${i}.description`] = "Description required";
      valid = false;
    }
    if (!item.quantity || item.quantity < 1) {
      errors[`line_items.${i}.quantity`] = "Quantity must be >=1";
      valid = false;
    }
    if (item.unit_price === null || item.unit_price < 0) {
      errors[`line_items.${i}.unit_price`] = "Unit price must be >=0";
      valid = false;
    }
  });

  return valid;
}

async function handleSubmit() {
  // if (!validate()) return;
  // try {
  //   if (isEdit.value) {
  //     await api.put(`/invoices/${form.id}`, form);
  //   } else {
  //     await api.post("/invoices", form);
  //   }
  //   router.push({ name: "invoices.list" });
  // } catch (err) {
  //   error.value = err.response?.data?.message || "Failed to save invoice";
  // }

  if (!validate()) return;

  const payload = { ...form };

  emit(isEdit.value ? "update-invoice" : "create-invoice", payload);
}
</script>
