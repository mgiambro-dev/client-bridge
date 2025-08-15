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
          v-if="fieldErrors('project_id').length"
          class="text-red-500 text-sm mt-1"
        >
          {{ fieldErrors("project_id")[0] }}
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
        <p
          v-if="fieldErrors('freelancer_id').length"
          class="text-red-500 text-sm mt-1"
        >
          {{ fieldErrors("freelancer_id")[0] }}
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
        <p
          v-if="fieldErrors('client_id').length"
          class="text-red-500 text-sm mt-1"
        >
          {{ fieldErrors("client_id")[0] }}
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
        <p v-if="fieldErrors('due_date').length" class="text-red-600 text-sm">
          {{ fieldErrors("due_date")[0] }}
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
                  :disabled="isView"
                  class="w-full border rounded px-2 py-1"
                />
              </td>
              <td class="p-2">
                <input
                  v-model="item.description"
                  type="text"
                  :disabled="isView"
                  class="w-full border rounded px-2 py-1"
                />
              </td>
              <td class="p-2">
                <input
                  v-model.number="item.unit_price"
                  type="number"
                  step="0.01"
                  :disabled="isView"
                  class="w-full border rounded px-2 py-1"
                />
              </td>
              <td class="p-2 text-center">
                <button
                  type="button"
                  @click="removeLineItem(index)"
                  class="text-red-500 hover:underline"
                  v-if="!isView && form.line_items.length > 1"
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
import { reactive, computed, watch } from "vue";
import { useAuthStore } from "../stores/auth";

const authStore = useAuthStore();

const props = defineProps({
  mode: { type: String, default: "create" }, // "create" | "edit" | "view"
  invoice: { type: Object, default: null },
  projects: { type: Array, default: () => [] },
  freelancers: { type: Array, default: () => [] },
  clients: { type: Array, default: () => [] },
  error: { type: String, default: "" },
});

const emit = defineEmits(["create-invoice", "update-invoice"]);

const isEdit = computed(() => props.mode === "edit");
const isView = computed(() => props.mode === "view");
const userRole = computed(() => authStore.user?.role || "");

const form = reactive({
  project_id: "",
  freelancer_id: "",
  client_id: "",
  due_date: "",
  status: "unpaid",
  line_items: [{ quantity: 1, description: "", unit_price: 0 }],
});

watch(
  () => props.invoice,
  (inv) => {
    if (!inv) return;
    form.project_id = inv.project_id;
    form.freelancer_id = inv.freelancer_id;
    form.client_id = inv.client_id;
    form.due_date = inv.due_date;
    form.status = inv.status;
    form.line_items =
      inv.line_items?.length > 0
        ? inv.line_items.map((li) => ({ ...li }))
        : [{ quantity: 1, description: "", unit_price: 0 }];
  },
  { immediate: true }
);

const totalAmount = computed(() =>
  form.line_items.reduce(
    (sum, item) => sum + (item.unit_price || 0) * (item.quantity || 0),
    0
  )
);

function addLineItem() {
  form.line_items.push({ quantity: 1, description: "", unit_price: 0 });
}

function removeLineItem(index) {
  form.line_items.splice(index, 1);
}

function handleSubmit() {
  // emit event to parent for create/update
  const payload = { ...form, amount: totalAmount.value };

  emit(isEdit.value ? "update-invoice" : "create-invoice", payload);
}
// function handleSubmit() {
//   const payload = {
//     project_id: form.project_id,
//     freelancer_id: form.freelancer_id,
//     client_id: form.client_id,
//     due_date: form.due_date,
//     status: form.status,
//     line_items: form.line_items.map(item => ({
//       quantity: item.quantity || 0,
//       description: item.description || "",
//       unit_price: item.unit_price || 0,
//     })),
//     amount: totalAmount.value,
//   };

//   emit(isEdit.value ? "update-invoice" : "create-invoice", payload);
// }


function fieldErrors(field) {
  return []; // integrate with parent store if needed
}
</script>
