import { createRouter, createWebHistory } from "vue-router";
import HomeView from "../views/HomeView.vue";
import DashboardView from "../views/DashboardView.vue";
import LoginView from "../views/LoginView.vue";
import ProjectForm from "../views/ProjectForm.vue";

//import App from '../App.vue'

const routes = [
  //{ path: '/', component: App },
  { path: "/home", component: HomeView },
  { path: "/login", name: "Login", component: LoginView },
  { path: "/dashboard", name: "Dashboard", component: DashboardView },
  { path: "/projects/create", name: "ProjectCreate", component: ProjectForm, meta: { requiresAuth: true } },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;
