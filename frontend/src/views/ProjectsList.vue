<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold">Projects</h1>
      <router-link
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
              <th class="px-4 py-2">Name</th>
              <th class="px-4 py-2">Client</th>
              <th class="px-4 py-2">Status</th>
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
              <td class="px-4 py-2 capitalize">{{ statusLabels[project.status] }}</td>
              <td class="p-2 border space-x-2">
                <!-- View: everyone -->
                <router-link
                  :to="`/projects/${project.id}`"
                  class="text-blue-600 hover:underline"
                >
                  View
                </router-link>

                <!-- Edit: admin OR owning freelancer -->
                <router-link
                  v-if="canEdit(project)"
                  :to="`/projects/${project.id}/edit`"
                  class="text-green-600 hover:underline"
                >
                  Edit
                </router-link>

                <!-- Delete: admin only -->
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
  projectsStore.fetchProjects();
});

const role = computed(() => auth.user?.role || null);
const userId = computed(() => auth.user?.id || null);

// Admins and clients can create projects
//const canCreate = computed(() => role.value === "admin" || role.value === "client");

// Only admin can delete
const canDelete = computed(() => role.value === "admin");

// Edit allowed for admin, or client-owner
function canEdit(project) {
  if (role.value === "admin") return true;
  if (role.value === "freelancer" && project.freelancer_id === userId.value) return true;
  return false;
}

function confirmDelete(id) {
  if (confirm("Delete this project? This cannot be undone.")) {
    projectsStore.deleteProject(id);
  }
}
</script>

