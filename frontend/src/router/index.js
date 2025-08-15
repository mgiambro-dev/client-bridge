import { createRouter, createWebHistory } from "vue-router";
import HomeView from "../views/HomeView.vue";
import DashboardView from "../views/DashboardView.vue";
import LoginView from "../views/LoginForm.vue";
import ProjectForm from "../views/ProjectForm.vue";
import RegisterView from "../views/RegisterForm.vue";
import ProfileView from "../views/ProfileForm.vue";
import PasswordForgotForm from "../views/PasswordForgotForm.vue";
import PasswordResetForm from "../views/PasswordResetForm.vue";
import InviteAcceptForm from "../views/InviteAcceptForm.vue";
import ProjectsView from "../views/ProjectsView.vue";
import ProjectDetail from "../views/ProjectDetail.vue";
import ProjectEdit from "../views/ProjectEdit.vue";

//import App from '../App.vue'

const routes = [
  { path: "/", component: DashboardView },
  { path: "/home", component: HomeView },
  { path: "/register", name: "Register", component: RegisterView },
  { path: "/profile", name: "Profile", component: ProfileView },
  { path: "/login", name: "Login", component: LoginView },
  { path: "/dashboard", name: "Dashboard", component: DashboardView },
  {
    path: "/projects/create",
    name: "ProjectCreate",
    component: ProjectForm,
    meta: { requiresAuth: true },
  },
  { path: "/projects", name: "Projects", component: ProjectsView },
  { path: "/projects/:id", component: ProjectDetail },
  { path: "/projects/:id/edit", component: ProjectEdit },
  {
    path: "/forgot-password",
    name: "Forgot Password",
    component: PasswordForgotForm,
  },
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
  {
    path: "/invoices",
    name: "invoices.index",
    component: () => import("../views/InvoiceList.vue"),
  },
  {
    path: "/invoices/create",
    name: "invoices.create",
    component: () => import("../views/CreateInvoice.vue"),
  },
  {
    path: "/invoices/:id",
    name: "invoices.view",
    component: () => import("../views/ViewInvoice.vue"),
    props: (route) => ({ view: true }), // optional
  },
  {
    path: "/invoices/:id/edit",
    name: "invoices.edit",
    component: () => import("../views/EditInvoice.vue"),
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;
