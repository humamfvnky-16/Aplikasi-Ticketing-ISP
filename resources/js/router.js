import { createRouter, createWebHistory } from 'vue-router';
import Login from './components/Login.vue';
import Dashboard from './components/Dashboard.vue';
import TicketList from './components/TicketList.vue';
import TicketDetail from './components/TicketDetail.vue';
import CreateTicket from './components/CreateTicket.vue';
import TechnicianTasks from './components/TechnicianTasks.vue';

const routes = [
  { path: '/login', component: Login },
  { path: '/dashboard', component: Dashboard },
  { path: '/tickets', component: TicketList },
  { path: '/tickets/:id', component: TicketDetail },
  { path: '/create-ticket', component: CreateTicket },
  { path: '/technician', component: TechnicianTasks },
  { path: '/', redirect: '/dashboard' }
];

const router = createRouter({
  history: createWebHistory(),
  routes
});

export default router;