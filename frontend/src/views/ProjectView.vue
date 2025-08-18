<template>
  <div class="max-w-4xl mx-auto p-6">
    <div v-if="projectsStore.loading" class="text-gray-500">
      Loading project...
    </div>
    <div v-else-if="projectsStore.error" class="text-red-600">
      {{ projectsStore.error }}
    </div>
    <div v-else-if="!project">
      <p class="text-gray-500">Project not found.</p>
    </div>
    <div v-else>
      <ProjectForm
        :project="project"
        :clients="clients"
        :freelancers="freelancers"
        mode="view"
      />
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import { useRoute } from "vue-router";
import { useProjectsStore } from "../stores/projects";
import ProjectForm from "../components/ProjectForm.vue";
import api from "../api/axios";
import { useAuthStore } from "../stores/auth";

const route = useRoute();
const projectsStore = useProjectsStore();
const authStore = useAuthStore();

const project = computed(() => projectsStore.currentProject);

const clients = ref([]);
const freelancers = ref([]);

onMounted(async () => {
  await projectsStore.fetchProject(route.params.id);

  try {
    const requests = [];
    if (authStore.user?.role !== "client") {
      requests.push(api.get("/clients"));
    } else {
      clients.value = [authStore.user];
    }

    // Only admins fetch freelancers
    if (authStore.user?.role === "admin") {
      requests.push(api.get("/freelancers"));
    } else if (authStore.user?.role === "freelancer") {
      freelancers.value = [authStore.user];
    }

    const results = await Promise.all(requests);
    let resIndex = 0;
    if (authStore.user?.role !== "client") {
      clients.value = results[resIndex++].data;
    }
    if (authStore.user?.role !== "freelancer") {
      freelancers.value = results[resIndex]?.data || [];
    }
  } catch (err) {
    console.error("Failed to load clients/freelancers", err);
  }
});
</script>
