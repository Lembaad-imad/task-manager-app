import { createRouter, createWebHistory } from "vue-router";

// Import your views
import Register from "@/views/Register.vue";
import Dashboard from "@/views/Dashboard.vue";
import LoginPage from "@/views/LoginPage.vue";
import Task from "@/views/Task.vue";

// Routes
const routes = [
  { path: "/", component: Dashboard },
  { path: "/login", component: LoginPage },
  { path: "/register", component: Register },
  { path: "/task", component: Task, meta: { requiresAuth: true } }, 
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to, from, next) => {
  const token = localStorage.getItem("token"); 

  if (to.meta.requiresAuth && !token) {
    next({ path: "/login" });
  } else {
    next();
  }
});

export default router;
