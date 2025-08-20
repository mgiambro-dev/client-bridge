import { createRouter, createWebHistory } from "vue-router";
import { useAuthStore } from "../stores/auth"; // make sure your auth store is imported
import HomeView from "../views/HomeView.vue";
import DashboardView from "../views/DashboardView.vue";
import LoginView from "../views/LoginForm.vue";
import RegisterView from "../views/RegisterForm.vue";
import ProfileView from "../views/ProfileForm.vue";
import PasswordForgotForm from "../views/PasswordForgotForm.vue";
import PasswordResetForm from "../views/PasswordResetForm.vue";
import InviteAcceptForm from "../views/InviteAcceptForm.vue";
import ProjectsList from "../views/ProjectsList.vue";
import ProjectEdit from "../views/ProjectEdit.vue";
import ProjectCreate from "../views/ProjectCreate.vue";
import ProjectView from "../views/ProjectView.vue";
import NotFound from "../views/NotFound.vue";
import UnAuthorized from "../views/UnAuthorized.vue";

// Role guard helper
function requireRole(allowedRoles) {
  return (to, from, next) => {
    const authStore = useAuthStore();
    const role = authStore.user?.role;
    if (allowedRoles.includes(role)) next();
    else next("/unauthorized"); // redirect if not allowed
  };
}

const routes = [
  { path: "/", component: DashboardView },
  { path: "/home", component: HomeView },
  { path: "/register", name: "Register", component: RegisterView },
  { path: "/profile", name: "Profile", component: ProfileView },
  { path: "/login", name: "Login", component: LoginView },
  { path: "/dashboard", name: "Dashboard", component: DashboardView },
  {
    path: "/forgot-password",
    name: "Forgot Password",
    component: PasswordForgotForm,
  },
  {
    path: "/reset-password",
    name: "Reset Password",
    component: PasswordResetForm,
  },
  {
    path: "/invite-accept",
    name: "Invitee Accept",
    component: InviteAcceptForm,
  },

  // Projects routes
  { path: "/projects", name: "projects.index", component: ProjectsList },
  {
    path: "/projects/create",
    name: "project.create",
    component: ProjectCreate,
    beforeEnter: requireRole(["admin", "freelancer"]),
  },
  { path: "/projects/:id", name: "project.view", component: ProjectView },
  {
    path: "/projects/:id/edit",
    name: "project.edit",
    component: ProjectEdit,
    beforeEnter: requireRole(["admin", "client", "freelancer"]),
  },

  // Invoices routes (kept as is)
  {
    path: "/invoices",
    name: "invoices.list",
    component: () => import("../views/InvoiceList.vue"),
  },
  {
    path: "/invoices/create",
    name: "invoices.create",
    component: () => import("../views/InvoiceCreate.vue"),
  },
  {
    path: "/invoices/:id",
    name: "invoices.view",
    component: () => import("../views/InvoiceView.vue"),
    props: (route) => ({ view: true }),
  },
  {
    path: "/invoices/:id/edit",
    name: "invoices.edit",
    component: () => import("../views/InvoiceEdit.vue"),
  },
  {
    path: "/not-found",
    name: "NotFound",
    component: NotFound,
  },
  {
    path: "/unauthorized",
    name: "UnAuthorized",
    component: UnAuthorized,
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;
