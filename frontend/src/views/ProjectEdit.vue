<script setup>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useProjectsStore } from "../stores/projects";
import { useAuthStore } from "../stores/auth";
import api from "../api/axios";
import ProjectForm from "../components/ProjectForm.vue";

const route = useRoute();
const router = useRouter();
const projectsStore = useProjectsStore();
const authStore = useAuthStore();

const project = ref({});
const clients = ref([]);
const freelancers = ref([]);

onMounted(async () => {
  // Fetch project
  const res = await api.get(`/projects/${route.params.id}`);
  project.value = res.data;

  // Fetch clients/freelancers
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

async function handleUpdate(data) {
  await projectsStore.updateProject(route.params.id, data);
  if (!projectsStore.error && Object.keys(projectsStore.errors).length === 0) {
    router.push("/projects");
  }
}
</script>

<template>
  <ProjectForm
    mode="edit"
    :project="project"
    :clients="clients"
    :freelancers="freelancers"
    :field-errors="projectsStore.errors" 
    @update-project="handleUpdate"
  />
</template>
