<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold">Projects</h1>
      <router-link
        v-if="canCreate"
        to="/projects/create"
        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
      >
        + New Project
      </router-link>
    </div>

    <div v-if="projectsStore.loading" class="text-gray-500">Loading...</div>
    <div v-else>
      <div class="max-h-96 overflow-y-auto border rounded-lg shadow">
        <table class="min-w-full bg-white">
          <thead class="bg-gray-100 sticky top-0 z-10">
            <tr class="text-left">
              <th class="px-4 py-2 cursor-pointer" @click="sort('name')">
                Name
                <span v-if="projectsStore.sortBy === 'name'">
                  {{ projectsStore.sortOrder === 'asc' ? '▲' : '▼' }}
                </span>
              </th>
              <th class="px-4 py-2 cursor-pointer" @click="sort('client')">
                Client
              </th>
              <th class="px-4 py-2 cursor-pointer" @click="sort('status')">
                Status
                <span v-if="projectsStore.sortBy === 'status'">
                  {{ projectsStore.sortOrder === 'asc' ? '▲' : '▼' }}
                </span>
              </th>
              <th class="p-2 border">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="project in projectsStore.projects"
              :key="project.id"
              class="border-t hover:bg-gray-50"
            >
              <td class="px-4 py-2">
                <router-link
                  :to="`/projects/${project.id}`"
                  class="text-blue-600 hover:underline"
                >
                  {{ project.name }}
                </router-link>
              </td>
              <td class="px-4 py-2">
                {{ project.client?.name || project.client?.email }}
              </td>
              <td class="px-4 py-2 capitalize">
                {{ statusLabels[project.status] }}
              </td>
              <td class="p-2 border space-x-2">
                <!-- <router-link
                  :to="`/projects/${project.id}`"
                  class="text-blue-600 hover:underline"
                >
                  View
                </router-link> -->
                <router-link
                  v-if="canEdit(project)"
                  :to="`/projects/${project.id}/edit`"
                  class="text-green-600 hover:underline"
                >
                  Edit
                </router-link>
                <button
                  v-if="canDelete"
                  @click="confirmDelete(project.id)"
                  class="text-red-600 hover:underline"
                >
                  Delete
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="flex justify-center mt-4 space-x-2">
        <button
          :disabled="projectsStore.page === 1"
          @click="projectsStore.setPage(projectsStore.page - 1)"
          class="px-3 py-1 bg-gray-200 rounded disabled:opacity-50"
        >
          Prev
        </button>
        <span>Page {{ projectsStore.page }} of {{ totalPages }}</span>
        <button
          :disabled="projectsStore.page >= totalPages"
          @click="projectsStore.setPage(projectsStore.page + 1)"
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
import { useProjectsStore } from "../stores/projects";
import { useAuthStore } from "../stores/auth";

const projectsStore = useProjectsStore();
const auth = useAuthStore();

const statusLabels = {
  draft: "Draft",
  in_progress: "Active",
  completed: "Completed",
};

onMounted(() => {
  projectsStore.fetchProjects({ paginate: true }); // Use pagination
});

const role = computed(() => auth.user?.role || null);
const userId = computed(() => auth.user?.id || null);

const canCreate = computed(
  () => role.value === "admin" || role.value === "freelancer"
);
const canDelete = computed(() => role.value === "admin");

function canEdit(project) {
  if (role.value === "admin") return true;
  if (role.value === "freelancer" && project.freelancer_id === userId.value)
    return true;
  return false;
}

function confirmDelete(id) {
  if (confirm("Delete this project? This cannot be undone.")) {
    projectsStore.deleteProject(id);
  }
}

// Sorting handler
function sort(column) {
  const order =
    projectsStore.sortBy === column && projectsStore.sortOrder === "asc"
      ? "desc"
      : "asc";
  projectsStore.setSort(column, order);
}

// Computed total pages
const totalPages = computed(() =>
  Math.ceil(projectsStore.total / projectsStore.perPage)
);
</script>
