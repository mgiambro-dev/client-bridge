<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-xl font-bold">Invoices</h1>

      <!-- Create: admin + freelancer -->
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
              <th class="p-2 border">#</th>
              <th class="p-2 border">Project</th>
              <th class="p-2 border">Client</th>
              <th class="p-2 border">Amount</th>
              <th class="p-2 border">Due Date</th>
              <th class="p-2 border">Status</th>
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
              <td class="p-2 border">
                ${{ Number(invoice.amount ?? 0).toFixed(2) }}
              </td>
              <td class="p-2 border">{{ invoice.due_date }}</td>
              <td class="p-2 border capitalize">{{ invoice.status }}</td>
              <td class="p-2 border space-x-2">
                <!-- View: everyone -->
                <router-link
                  :to="`/invoices/${invoice.id}`"
                  class="text-blue-600 hover:underline"
                >
                  View
                </router-link>

                <!-- Edit: admin OR owning freelancer -->
                <router-link
                  v-if="canEdit(invoice)"
                  :to="`/invoices/${invoice.id}/edit`"
                  class="text-green-600 hover:underline"
                >
                  Edit
                </router-link>

                <!-- Delete: admin only -->
                <button
                  v-if="canDelete"
                  @click="confirmDelete(invoice.id)"
                  class="text-red-600 hover:underline"
                >
                  Delete
                </button>
              </td>
            </tr>

            <!-- Empty state -->
            <tr v-if="!invoicesStore.invoices?.length">
              <td class="p-4 text-center text-gray-500" colspan="7">
                No invoices found.
              </td>
            </tr>
          </tbody>
        </table>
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

// Filtered invoices based on user role
const visibleInvoices = computed(() => {
  if (!invoicesStore.invoices) return [];

  switch (role.value) {
    case "admin":
      return invoicesStore.invoices; // see all
    case "freelancer":
      return invoicesStore.invoices.filter(
        (inv) => inv.freelancer_id === userId.value
      );
    case "client":
      return invoicesStore.invoices.filter(
        (inv) => inv.client_id === userId.value
      );
    default:
      return []; // no role, no access
  }
});


onMounted(() => {
  invoicesStore.fetchInvoices();
});

// Role helpers (no dependency on getters; works with your existing auth store)
const role = computed(() => auth.user?.role || null);
const userId = computed(() => auth.user?.id || null);

const canCreate = computed(() => role.value === "admin" || role.value === "freelancer");
const canDelete = computed(() => role.value === "admin" || role.value === "freelancer");

// Edit allowed for admin, or freelancer who owns the invoice
function canEdit(project) {
  if (role.value === "admin") return true;
  if (role.value === "freelancer" && project.freelancer_id === userId.value) return true;
  return false;
}

function confirmDelete(id) {
  if (confirm("Delete this invoice? This cannot be undone.")) {
    invoicesStore.deleteInvoice(id);
  }
}
</script>
