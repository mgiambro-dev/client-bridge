<script setup>
import { ref, computed, onMounted } from "vue";
import { useAuthStore } from "../stores/auth";
import { useProjectsStore } from "../stores/projects";
import api from "../api/axios";

const auth = useAuthStore();
const projectsStore = useProjectsStore();
const clients = ref([]);
const role = auth.user?.role;

const allSteps = {
  freelancer: ["Profile", "First Project", "Finish"],
  admin: ["Profile", "First Project", "Finish"],
  client: ["Profile", "Finish"],
};

const steps = allSteps[role] || ["Profile", "Finish"];
const step = ref(0);

const profile = ref({
  name: auth.user?.name || "",
  company: "",
});

const project = ref({
  name: "",
  description: "",
});

function nextStep() {
  if (step.value < steps.length - 1) step.value++;
}

onMounted(async () => {
  try {
    const res = await api.get("/clients");
    clients.value = res.data;
  } catch (err) {
    console.error("Failed to fetch clients", err);
  }
});

// Profile save
async function saveProfile() {
  try {
    await api.put(`/users/${auth.user.id}`, {
      name: profile.value.name,
      company: role === "client" ? profile.value.company : null,
    });
    await auth.fetchUser(); // refresh local auth store
    nextStep();
  } catch (err) {
    console.error("Failed to save profile", err);
  }
}

// Project creation (freelancers/admins only)
async function createProject() {
  try {
    console.log(project.value);
    await projectsStore.createProject({ ...project.value, onboarding: true });
    nextStep();
  } catch (e) {
    console.error("Failed to create project", e);
  }
}

// Complete onboarding
async function completeOnboarding() {
  try {
    await api.post("/onboarding/complete");
    await auth.fetchUser(); // refresh store with onboarded_at
  } catch (e) {
    console.error("Failed to complete onboarding", e);
  }
}

// Helpers
const currentStep = computed(() => steps[step.value]);
</script>

<template>
  <div class="max-w-2xl mx-auto p-6 bg-white shadow rounded-lg">
    <!-- Indicators -->
    <div class="flex justify-between mb-6">
      <div v-for="(s, idx) in steps" :key="s" class="flex-1 text-center">
        <div
          class="w-10 h-10 mx-auto rounded-full flex items-center justify-center"
          :class="
            idx === step
              ? 'bg-blue-600 text-white'
              : 'bg-gray-200 text-gray-600'
          "
        >
          {{ idx + 1 }}
        </div>
        <p class="mt-2 text-sm">{{ s }}</p>
      </div>
    </div>

    <!-- Profile -->
    <div v-if="currentStep === 'Profile'">
      <h2 class="text-xl font-bold mb-4">Welcome! Let’s set up your profile</h2>
      <form @submit.prevent="saveProfile">
        <div class="mb-4">
          <label class="block text-sm font-medium">Full Name</label>
          <input
            v-model="profile.name"
            type="text"
            class="w-full border rounded p-2"
            required
          />
        </div>
        <div class="mb-4" v-if="role === 'client'">
          <label class="block text-sm font-medium">Company Name</label>
          <input
            v-model="profile.company"
            type="text"
            class="w-full border rounded p-2"
          />
        </div>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">
          Next
        </button>
      </form>
    </div>

    <!-- Project (freelancers/admins only) -->
    <div
      v-else-if="
        currentStep === 'First Project' &&
        (role === 'freelancer' || role === 'admin')
      "
    >
      <h2 class="text-xl font-bold mb-4">Create your first project</h2>
      <form @submit.prevent="createProject">
        <div class="mb-4">
          <label class="block text-sm font-medium">Project Name</label>
          <input
            v-model="project.name"
            type="text"
            class="w-full border rounded p-2"
            required
          />
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium">Client</label>
          <select
            v-model="project.client_id"
            class="w-full border rounded p-2"
            required
          >
            <option value="" disabled>Select a client</option>
            <option v-for="c in clients" :key="c.id" :value="c.id">
              {{ c.name || c.email }}
            </option>
          </select>
        </div>
        <div class="mb-4">
          <label class="block text-sm font-medium">Description</label>
          <textarea
            v-model="project.description"
            class="w-full border rounded p-2"
          ></textarea>
        </div>
        <div class="flex space-x-2">
          <button
            type="submit"
            class="px-4 py-2 bg-blue-600 text-white rounded"
          >
            Create
          </button>
          <button
            type="button"
            @click="nextStep"
            class="px-4 py-2 bg-gray-300 rounded"
          >
            Skip
          </button>
        </div>
      </form>
    </div>

    <!-- Finish -->
    <div v-else-if="currentStep === 'Finish'" class="text-center">
      <h2 class="text-2xl font-bold mb-4">🎉 All done!</h2>
      <p class="mb-6">
        Your account is ready. You can start managing projects and invoices.
      </p>
      <router-link
        to="/dashboard"
        @click.prevent="completeOnboarding"
        class="px-6 py-3 bg-green-600 text-white rounded hover:bg-green-700"
      >
        Go to Dashboard
      </router-link>
    </div>
  </div>
</template>
