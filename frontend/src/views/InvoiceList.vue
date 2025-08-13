<template>
  <div class="max-w-4xl mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-xl font-bold">Invoices</h1>
      <router-link
        to="/invoices/create"
        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
      >
        Create Invoice
      </router-link>
    </div>

    <div v-if="loading">Loading invoices...</div>
    <div v-else-if="error" class="text-red-600">{{ error }}</div>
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
              v-for="invoice in invoicesStore.invoices"
              :key="invoice.id"
              class="hover:bg-gray-50"
            >
              <td class="p-2 border">{{ invoice.id }}</td>
              <td class="p-2 border">{{ invoice.project?.name || "N/A" }}</td>
              <td class="p-2 border">{{ invoice.client?.name || "N/A" }}</td>
              <td class="p-2 border">${{ invoice.amount }}</td>
              <td class="p-2 border">{{ invoice.due_date }}</td>
              <td class="p-2 border capitalize">{{ invoice.status }}</td>
              <td class="p-2 border space-x-2">
                <router-link
                  :to="`/invoices/${invoice.id}`"
                  class="text-blue-600 hover:underline"
                  >View</router-link
                >
                <router-link
                  :to="`/invoices/${invoice.id}/edit`"
                  class="text-green-600 hover:underline"
                  >Edit</router-link
                >
                <button
                  @click="invoicesStore.deleteInvoice(invoice.id)"
                  class="text-red-600 hover:underline"
                >
                  Delete
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from "vue";
import { useInvoicesStore } from "../stores/invoices";

const invoicesStore = useInvoicesStore();

onMounted(() => {
  invoicesStore.fetchInvoices();
});
</script>
