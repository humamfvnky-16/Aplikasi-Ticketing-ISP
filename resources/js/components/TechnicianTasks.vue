<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex">
            <div class="flex-shrink-0 flex items-center text-xl font-bold">Technician Tasks</div>
          </div>
          <div class="flex items-center">
            <button @click="logout" class="text-gray-700 hover:text-gray-900">Logout</button>
          </div>
        </div>
      </div>
    </nav>

    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <div class="px-4 py-6 sm:px-0">
        <h2 class="text-2xl font-bold mb-4">My Assigned Tickets</h2>
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
          <ul class="divide-y divide-gray-200">
            <li v-for="ticket in tickets" :key="ticket.id" class="px-6 py-4">
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="text-lg font-medium text-gray-900">{{ ticket.title }}</h3>
                  <p class="text-sm text-gray-500">{{ ticket.customer.name }}</p>
                  <p class="text-sm text-gray-500">Status: <span :class="getStatusClass(ticket.status)">{{ ticket.status }}</span></p>
                </div>
                <div class="flex space-x-2">
                  <button v-if="ticket.status === 'assigned'" @click="updateStatus(ticket, 'on_the_way')" class="bg-blue-500 text-white px-3 py-1 rounded text-sm">On The Way</button>
                  <button v-if="ticket.status === 'on_the_way'" @click="updateStatus(ticket, 'on_site')" class="bg-green-500 text-white px-3 py-1 rounded text-sm">On Site</button>
                  <button v-if="ticket.status === 'on_site'" @click="updateStatus(ticket, 'resolved')" class="bg-purple-500 text-white px-3 py-1 rounded text-sm">Resolved</button>
                  <router-link :to="`/tickets/${ticket.id}`" class="text-blue-600 hover:text-blue-900">View</router-link>
                </div>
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
      tickets: []
    };
  },
  async mounted() {
    const token = localStorage.getItem('token');
    if (!token) {
      this.$router.push('/login');
      return;
    }
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;

    try {
      const response = await axios.get('/api/tickets?status=assigned');
      this.tickets = response.data.data;
    } catch (error) {
      console.error(error);
    }
  },
  methods: {
    async updateStatus(ticket, status) {
      try {
        await axios.post(`/api/tickets/${ticket.id}/status`, { status });
        ticket.status = status;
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