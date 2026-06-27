<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex">
            <router-link to="/tickets" class="flex-shrink-0 flex items-center text-xl font-bold">← Back to Tickets</router-link>
          </div>
        </div>
      </div>
    </nav>

    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <div class="px-4 py-6 sm:px-0">
        <div v-if="ticket" class="bg-white shadow rounded-lg p-6">
          <h2 class="text-2xl font-bold mb-4">{{ ticket.title }}</h2>
          <p class="mb-2"><strong>Customer:</strong> {{ ticket.customer.name }}</p>
          <p class="mb-2"><strong>Description:</strong> {{ ticket.description }}</p>
          <p class="mb-2"><strong>Status:</strong> <span :class="getStatusClass(ticket.status)">{{ ticket.status }}</span></p>
          <p class="mb-2"><strong>Priority:</strong> {{ ticket.priority }}</p>
          <p class="mb-2"><strong>Assigned to:</strong> {{ ticket.assigned_user ? ticket.assigned_user.name : 'Not assigned' }}</p>

          <!-- Status update for technician -->
          <div v-if="userRole === 'technician'" class="mt-4">
            <select v-model="newStatus" class="border p-2 rounded mr-2">
              <option value="on_the_way">On The Way</option>
              <option value="on_site">On Site</option>
              <option value="resolved">Resolved</option>
            </select>
            <button @click="updateStatus" class="bg-blue-500 text-white px-4 py-2 rounded">Update Status</button>
          </div>

          <!-- Logs -->
          <div class="mt-6">
            <h3 class="text-lg font-semibold mb-2">Activity Log</h3>
            <ul class="space-y-2">
              <li v-for="log in ticket.logs" :key="log.id" class="border-l-4 border-blue-500 pl-4">
                <p>{{ log.status }} - {{ log.created_at }}</p>
                <p v-if="log.note">{{ log.note }}</p>
              </li>
            </ul>
          </div>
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
      ticket: null,
      newStatus: '',
      userRole: ''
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
      const response = await axios.get('/api/user');
      this.userRole = response.data.role;

      const ticketResponse = await axios.get(`/api/tickets/${this.$route.params.id}`);
      this.ticket = ticketResponse.data;
    } catch (error) {
      console.error(error);
    }
  },
  methods: {
    async updateStatus() {
      try {
        await axios.post(`/api/tickets/${this.ticket.id}/status`, { status: this.newStatus });
        this.ticket.status = this.newStatus;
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
    }
  }
};
</script>