<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-xl font-bold">Invoices</h1>

      <router-link
        v-if="canCreate"
        to="/invoices/create"
        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
      >
        Create Invoice
      </router-link>
    </div>

    <div v-if="invoicesStore.loading">Loading invoices...</div>
    <div v-else-if="invoicesStore.error" class="text-red-600">
      {{ invoicesStore.error }}
    </div>
    <div v-else>
      <div class="max-h-96 overflow-y-auto border rounded-lg shadow">
        <table class="w-full border-collapse border border-gray-300">
          <thead class="bg-gray-100 sticky top-0 z-10">
            <tr>
              <th class="p-2 border cursor-pointer" @click="sort('id')">
                #
                <span v-if="invoicesStore.sortBy === 'id'">
                  {{ invoicesStore.sortOrder === 'asc' ? '▲' : '▼' }}
                </span>
              </th>
              <th class="p-2 border cursor-pointer" @click="sort('project')">Project</th>
              <th class="p-2 border cursor-pointer" @click="sort('client')">Client</th>
              <th class="p-2 border cursor-pointer" @click="sort('amount')">Amount</th>
              <th class="p-2 border cursor-pointer" @click="sort('due_date')">Due Date</th>
              <th class="p-2 border cursor-pointer" @click="sort('status')">Status</th>
              <th class="p-2 border">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="invoice in visibleInvoices"
              :key="invoice.id"
              class="hover:bg-gray-50"
            >
              <td class="p-2 border">{{ invoice.id }}</td>
              <td class="p-2 border">{{ invoice.project?.name || "N/A" }}</td>
              <td class="p-2 border">{{ invoice.client?.name || "N/A" }}</td>
              <td class="p-2 border">${{ Number(invoice.amount ?? 0).toFixed(2) }}</td>
              <td class="p-2 border">{{ invoice.due_date }}</td>
              <td class="p-2 border capitalize">{{ invoice.status }}</td>
              <td class="p-2 border space-x-2">
                <router-link
                  :to="`/invoices/${invoice.id}`"
                  class="text-blue-600 hover:underline"
                >
                  View
                </router-link>

                <router-link
                  v-if="canEdit(invoice)"
                  :to="`/invoices/${invoice.id}/edit`"
                  class="text-green-600 hover:underline"
                >
                  Edit
                </router-link>

                <button
                  v-if="canDelete"
                  @click="confirmDelete(invoice.id)"
                  class="text-red-600 hover:underline"
                >
                  Delete
                </button>
              </td>
            </tr>

            <tr v-if="!visibleInvoices.length">
              <td class="p-4 text-center text-gray-500" colspan="7">
                No invoices found.
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="flex justify-center mt-4 space-x-2">
        <button
          :disabled="invoicesStore.page === 1"
          @click="invoicesStore.setPage(invoicesStore.page - 1)"
          class="px-3 py-1 bg-gray-200 rounded disabled:opacity-50"
        >
          Prev
        </button>
        <span>Page {{ invoicesStore.page }} of {{ totalPages }}</span>
        <button
          :disabled="invoicesStore.page >= totalPages"
          @click="invoicesStore.setPage(invoicesStore.page + 1)"
          class="px-3 py-1 bg-gray-200 rounded disabled:opacity-50"
        >
          Next
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted } from "vue";
import { useInvoicesStore } from "../stores/invoices";
import { useAuthStore } from "../stores/auth";

const invoicesStore = useInvoicesStore();
const auth = useAuthStore();

// Role helpers
const role = computed(() => auth.user?.role || null);
const userId = computed(() => auth.user?.id || null);

const canCreate = computed(() => role.value === "admin" || role.value === "freelancer");
const canDelete = computed(() => role.value === "admin" || role.value === "freelancer");

function canEdit(invoice) {
  if (role.value === "admin") return true;
  if (role.value === "freelancer" && invoice.freelancer_id === userId.value) return true;
  return false;
}

function confirmDelete(id) {
  if (confirm("Delete this invoice? This cannot be undone.")) {
    invoicesStore.deleteInvoice(id);
  }
}

// Sorting handler
function sort(column) {
  const order =
    invoicesStore.sortBy === column && invoicesStore.sortOrder === "asc"
      ? "desc"
      : "asc";
  invoicesStore.setSort(column, order);
}

// Filtered invoices based on role
const visibleInvoices = computed(() => {
  if (!invoicesStore.invoices) return [];
  switch (role.value) {
    case "admin": return invoicesStore.invoices;
    case "freelancer": return invoicesStore.invoices.filter(inv => inv.freelancer_id === userId.value);
    case "client": return invoicesStore.invoices.filter(inv => inv.client_id === userId.value);
    default: return [];
  }
});

// Total pages
const totalPages = computed(() =>
  Math.ceil(invoicesStore.total / invoicesStore.perPage)
);

onMounted(() => {
  invoicesStore.fetchInvoices({ paginate: true });
});
</script>
