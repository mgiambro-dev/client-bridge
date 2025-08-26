<template>
  <div class="p-6">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-3xl font-bold">Dashboard</h1>
      <router-link
        to="/users/invite"
        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
      >
        Invite User
      </router-link>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
      <div class="bg-white shadow rounded-lg p-4">
        <p class="text-gray-500">Total Projects</p>
        <p class="text-2xl font-semibold">{{ stats.total }}</p>
      </div>
      <div class="bg-white shadow rounded-lg p-4">
        <p class="text-gray-500">Active Projects</p>
        <p class="text-2xl font-semibold">{{ stats.active }}</p>
      </div>
      <div class="bg-white shadow rounded-lg p-4">
        <p class="text-gray-500">Completed Projects</p>
        <p class="text-2xl font-semibold">{{ stats.completed }}</p>
      </div>
    </div>

    <!-- Pie Chart -->
    <div class="bg-white shadow rounded-lg p-6 mb-8">
      <h2 class="text-xl font-bold mb-4">Projects by Status</h2>
      <apexchart
        type="pie"
        :series="chartSeries"
        :options="chartOptions"
        width="100%"
        height="300"
      />
    </div>

    <!-- Bar Chart: Monthly Invoices -->
    <div class="bg-white shadow rounded-lg p-6 mb-8">
      <h2 class="text-xl font-bold mb-4">Monthly Invoices (Paid vs Unpaid)</h2>
      <apexchart
        type="bar"
        :series="invoiceChartSeries"
        :options="invoiceChartOptions"
        width="100%"
        height="350"
      />
    </div>

    <!-- Monthly Revenue Chart -->
    <div class="bg-white shadow rounded-lg p-6 mb-8">
      <h2 class="text-xl font-bold mb-4">Monthly Revenue ($)</h2>
      <apexchart
        type="line"
        :series="revenueChartSeries"
        :options="revenueChartOptions"
        width="100%"
        height="350"
      />
    </div>

    <!-- Recent Activity -->
    <div class="mt-8">
      <h2 class="text-xl font-bold mb-4">Recent Activity</h2>
      <ul
        class="divide-y divide-gray-200 bg-white shadow rounded-lg max-h-96 overflow-y-auto"
        @touchstart.passive
        @touchmove.passive
      >
        <li
          v-for="invoice in invoicesStore.invoices.slice(0, 5)"
          :key="invoice.id"
          class="p-4"
        >
          <p class="text-gray-700">
            Invoice #{{ invoice.id }} —
            <span
              :class="
                invoice.status === 'paid' ? 'text-green-600' : 'text-red-600'
              "
            >
              {{ invoice.status }}
            </span>
          </p>
          <p class="text-sm text-gray-500">{{ formatDate(invoice.created_at) }}</p>
        </li>
      </ul>
    </div>
  </div>
</template>


<script setup>
import { computed, onMounted } from "vue";
import { useProjectsStore } from "../stores/projects";
import { useInvoicesStore } from "../stores/invoices";
import dayjs from "dayjs";

const projectsStore = useProjectsStore();
const invoicesStore = useInvoicesStore();

function formatDate(dateString) {
  return dayjs(dateString).format("MMMM D, YYYY h:mm A")
}

onMounted(() => {
  if (!projectsStore.projects.length) projectsStore.fetchProjects();
  if (!invoicesStore.invoices.length) invoicesStore.fetchInvoices();
});

// --- Stats ---
const stats = computed(() => {
  const projects = projectsStore.projects || [];
  return {
    total: projects.length,
    active: projects.filter((p) => p.status === "in_progress").length,
    completed: projects.filter((p) => p.status === "completed").length,
  };
});

// --- Projects Pie Chart ---
const chartSeries = computed(() => {
  const s = stats.value;
  if (!s) return [0, 0, 0];
  return [s.active, s.completed, Math.max(s.total - s.active - s.completed, 0)];
});

const chartOptions = {
  labels: ["Active", "Completed", "Other"],
  colors: ["#60A5FA", "#34D399", "#FBBF24"],
  legend: { position: "bottom" },
  dataLabels: { enabled: true },
  tooltip: { enabled: true },
};

// --- Monthly Invoices Bar Chart ---
const invoiceChartSeries = computed(() => {
  const invoices = invoicesStore.invoices || [];
  const months = Array.from({ length: 6 }, (_, i) =>
    dayjs().subtract(5 - i, "month").format("MMM")
  );

  const paid = Array(6).fill(0);
  const unpaid = Array(6).fill(0);

  invoices.forEach((inv) => {
    const monthIndex = months.indexOf(dayjs(inv.created_at).format("MMM"));
    if (monthIndex !== -1) {
      if (inv.status === "paid") paid[monthIndex] += 1;
      else unpaid[monthIndex] += 1;
    }
  });

  return [
    { name: "Paid", data: paid },
    { name: "Unpaid", data: unpaid },
  ];
});

const invoiceChartOptions = computed(() => ({
  chart: { stacked: true, toolbar: { show: false } },
  plotOptions: { bar: { horizontal: false, columnWidth: "50%" } },
  xaxis: {
    categories: Array.from({ length: 6 }, (_, i) =>
      dayjs().subtract(5 - i, "month").format("MMM")
    ),
  },
  colors: ["#34D399", "#F87171"], // green/red
  legend: { position: "bottom" },
  dataLabels: { enabled: true },
  tooltip: { y: { formatter: (val) => `${val} invoices` } },
}));

// --- Monthly Revenue Line Chart ---
const revenueChartSeries = computed(() => {
  const invoices = invoicesStore.invoices || [];
  const months = Array.from({ length: 6 }, (_, i) =>
    dayjs().subtract(5 - i, "month").format("MMM")
  );

  const revenue = Array(6).fill(0);
  invoices.forEach((inv) => {
    if (inv.status === "paid") {
      const monthIndex = months.indexOf(dayjs(inv.created_at).format("MMM"));
      if (monthIndex !== -1) revenue[monthIndex] += Number(inv.amount ?? 0);
    }
  });

  return [{ name: "Revenue", data: revenue }];
});

const revenueChartOptions = computed(() => ({
  chart: { toolbar: { show: false } },
  xaxis: {
    categories: Array.from({ length: 6 }, (_, i) =>
      dayjs().subtract(5 - i, "month").format("MMM")
    ),
  },
  dataLabels: { enabled: true },
  tooltip: { y: { formatter: (val) => `$${val.toFixed(2)}` } },
  colors: ["#3B82F6"],
}));
</script>

