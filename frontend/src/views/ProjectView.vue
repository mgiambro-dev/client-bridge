<template>
  <div class="max-w-4xl mx-auto p-6">
    <div v-if="projectsStore.loading" class="text-gray-500">Loading project...</div>
    <div v-else-if="projectsStore.error" class="text-red-600">{{ projectsStore.error }}</div>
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

const route = useRoute();
const projectsStore = useProjectsStore();

const project = computed(() => projectsStore.currentProject);

const clients = ref([]);
const freelancers = ref([]);

onMounted(async () => {
  await projectsStore.fetchProject(route.params.id);

  try {
    const [clientsRes, freelancersRes] = await Promise.all([
      api.get("/clients"),
      api.get("/freelancers"),
    ]);
    clients.value = clientsRes.data;
    freelancers.value = freelancersRes.data;
  } catch (err) {
    console.error("Failed to fetch clients/freelancers", err);
  }
});
</script>
