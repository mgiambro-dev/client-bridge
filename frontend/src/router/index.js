import { createRouter, createWebHistory } from "vue-router";
import { useAuthStore } from "../stores/auth"; // make sure your auth store is imported
import HomeView from "../views/HomeView.vue";
import DashboardView from "../views/DashboardView.vue";
import LoginView from "../views/LoginForm.vue";
import RegisterView from "../views/RegisterForm.vue";
import ProfileView from "../views/ProfileForm.vue";
import PasswordForgotForm from "../views/PasswordForgotForm.vue";
import PasswordResetForm from "../views/PasswordResetForm.vue";
import ProjectsList from "../views/ProjectsList.vue";
import ProjectEdit from "../views/ProjectEdit.vue";
import ProjectCreate from "../views/ProjectCreate.vue";
import ProjectView from "../views/ProjectView.vue";
import NotFound from "../views/NotFound.vue";
import Unauthorized from "../views/Unauthorized.vue";
import Onboarding from "../views/Onboarding.vue";
import InviteUser from "../views/InviteUser.vue";
import InviteAccept from "../views/InviteAccept.vue";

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
    name: "Unauthorized",
    component: Unauthorized,
  },
  {
    path: "/onboarding",
    name: "Onboarding",
    component: Onboarding,
    meta: { requiresAuth: true }, // must be logged in
  },
  {
    path: "/users/invite",
    name: "InviteUser",
    component: InviteUser,
    meta: { requiresAuth: true, roles: ["admin", "freelancer"] },
  },
  {
    path: "/invite-accept",
    name: "Invitee Accept",
    component: InviteAccept,
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

// 🔑 Navigation Guard
router.beforeEach((to, from, next) => {
  const auth = useAuthStore();

  // Redirect to login if not authenticated
  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return next("/login");
  }

  // If user is logged in but hasn't onboarded, always send them to onboarding
  if (
    auth.isAuthenticated &&
    !auth.user?.onboarded_at &&
    to.name !== "Onboarding"
  ) {
    return next({ name: "Onboarding" });
  }

  next();
});

export default router;
