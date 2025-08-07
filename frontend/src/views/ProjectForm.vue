<template>
  <div class="p-6 max-w-xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Create New Project</h1>

    <form @submit.prevent="submit">
      <div class="mb-4">
        <label class="block text-sm font-medium mb-1" for="name"
          >Project Name</label
        >
        <input
          v-model="form.name"
          id="name"
          type="text"
          class="w-full border rounded px-3 py-2"
          required
        />
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium mb-1" for="description"
          >Description</label
        >
        <textarea
          v-model="form.description"
          id="description"
          class="w-full border rounded px-3 py-2"
          rows="4"
        ></textarea>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Client</label>
        <select
          v-model="form.client_id"
          class="w-full border rounded px-3 py-2"
        >
          <option disabled value="">Select a client</option>
          <option v-for="client in clients" :key="client.id" :value="client.id">
            {{ client.name || client.email }}
          </option>
        </select>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Freelancer</label>
        <select
          v-model="form.freelancer_id"
          class="w-full border rounded px-3 py-2"
        >
          <option disabled value="">Select a freelancer</option>
          <option
            v-for="freelancer in freelancers"
            :key="freelancer.id"
            :value="freelancer.id"
          >
            {{ freelancer.name || freelancer.email }}
          </option>
        </select>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Status</label>
        <select v-model="form.status" class="w-full border rounded px-3 py-2">
          <option value="draft">Draft</option>
          <option value="active">Active</option>
          <option value="completed">Completed</option>
        </select>
      </div>

      <button
        type="submit"
        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
      >
        Create Project
      </button>
    </form>

    <p v-if="message" class="mt-4 text-green-600">{{ message }}</p>
    <p v-if="error" class="mt-4 text-red-600">{{ error }}</p>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import api from "../api/axios";
import { useRouter } from "vue-router";

const router = useRouter();

const form = ref({
  name: "",
  description: "",
  status: "draft",
  client_id: null,
});

const clients = ref([]);
const freelancers = ref([]);
const message = ref("");
const error = ref("");

async function submit() {
  try {
    const res = await api.post("/projects", form.value);
    message.value = "Project created!";
    router.push("/dashboard");
  } catch (err) {
    console.error(err);
    error.value = "Failed to create project. Check your role and input.";
  }
}

onMounted(async () => {
  try {
    const [clientsRes, freelancersRes] = await Promise.all([
      api.get("/clients"),
      api.get("/freelancers"),
    ]);
    clients.value = clientsRes.data;
    freelancers.value = freelancersRes.data;
  } catch (err) {
    console.error("Failed to load users", err);
  }

  // Pre-fill freelancer if user is freelancer
  const me = JSON.parse(localStorage.getItem("user"));
  if (me?.role === "freelancer") {
    form.value.freelancer_id = me.id;
  }
});
</script>
