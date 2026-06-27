<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex">
            <router-link to="/dashboard" class="flex-shrink-0 flex items-center text-xl font-bold">Ticketing System</router-link>
          </div>
          <div class="flex items-center space-x-4">
            <router-link to="/create-ticket" class="bg-blue-500 text-white px-4 py-2 rounded">Create Ticket</router-link>
            <button @click="logout" class="text-gray-700 hover:text-gray-900">Logout</button>
          </div>
        </div>
      </div>
    </nav>

    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <div class="px-4 py-6 sm:px-0">
        <h2 class="text-2xl font-bold mb-4">Tickets</h2>
        <div class="mb-4 flex space-x-4">
          <select v-model="filters.status" @change="fetchTickets" class="border p-2 rounded">
            <option value="">All Status</option>
            <option value="open">Open</option>
            <option value="assigned">Assigned</option>
            <option value="on_the_way">On The Way</option>
            <option value="on_site">On Site</option>
            <option value="resolved">Resolved</option>
            <option value="closed">Closed</option>
          </select>
          <select v-model="filters.priority" @change="fetchTickets" class="border p-2 rounded">
            <option value="">All Priority</option>
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
            <option value="urgent">Urgent</option>
          </select>
        </div>
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
          <ul class="divide-y divide-gray-200">
            <li v-for="ticket in tickets" :key="ticket.id" class="px-6 py-4">
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="text-lg font-medium text-gray-900">{{ ticket.title }}</h3>
                  <p class="text-sm text-gray-500">{{ ticket.customer.name }}</p>
                  <p class="text-sm text-gray-500">Status: <span :class="getStatusClass(ticket.status)">{{ ticket.status }}</span></p>
                  <p class="text-sm text-gray-500">Priority: {{ ticket.priority }}</p>
                </div>
                <router-link :to="`/tickets/${ticket.id}`" class="text-blue-600 hover:text-blue-900">View</router-link>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </main>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      tickets: [],
      filters: {
        status: '',
        priority: ''
      }
    };
  },
  async mounted() {
    this.fetchTickets();
  },
  methods: {
    async fetchTickets() {
      const token = localStorage.getItem('token');
      if (!token) {
        this.$router.push('/login');
        return;
      }
      axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;

      try {
        const params = {};
        if (this.filters.status) params.status = this.filters.status;
        if (this.filters.priority) params.priority = this.filters.priority;

        const response = await axios.get('/api/tickets', { params });
        this.tickets = response.data.data;
      } catch (error) {
        console.error(error);
      }
    },
    getStatusClass(status) {
      const classes = {
        open: 'text-yellow-600',
        assigned: 'text-blue-600',
        on_the_way: 'text-purple-600',
        on_site: 'text-orange-600',
        resolved: 'text-green-600',
        closed: 'text-gray-600'
      };
      return classes[status] || 'text-gray-600';
    },
    logout() {
      localStorage.removeItem('token');
      this.$router.push('/login');
    }
  }
};
</script>