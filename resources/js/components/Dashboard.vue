<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex">
            <div class="flex-shrink-0 flex items-center">
              <h1 class="text-xl font-bold">Ticketing System</h1>
            </div>
          </div>
          <div class="flex items-center">
            <button @click="logout" class="text-gray-700 hover:text-gray-900">Logout</button>
          </div>
        </div>
      </div>
    </nav>

    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <div class="px-4 py-6 sm:px-0">
        <h2 class="text-2xl font-bold mb-4">Dashboard</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div class="bg-white p-4 rounded shadow">
            <h3 class="text-lg font-semibold">Total Tickets</h3>
            <p class="text-2xl">{{ stats.total }}</p>
          </div>
          <div class="bg-white p-4 rounded shadow">
            <h3 class="text-lg font-semibold">Open Tickets</h3>
            <p class="text-2xl">{{ stats.open }}</p>
          </div>
          <div class="bg-white p-4 rounded shadow">
            <h3 class="text-lg font-semibold">Resolved Tickets</h3>
            <p class="text-2xl">{{ stats.resolved }}</p>
          </div>
          <div class="bg-white p-4 rounded shadow">
            <h3 class="text-lg font-semibold">Closed Tickets</h3>
            <p class="text-2xl">{{ stats.closed }}</p>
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
      stats: {
        total: 0,
        open: 0,
        resolved: 0,
        closed: 0
      }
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
      const response = await axios.get('/api/tickets');
      const tickets = response.data.data;
      this.stats.total = tickets.length;
      this.stats.open = tickets.filter(t => t.status === 'open').length;
      this.stats.resolved = tickets.filter(t => t.status === 'resolved').length;
      this.stats.closed = tickets.filter(t => t.status === 'closed').length;
    } catch (error) {
      console.error(error);
    }
  },
  methods: {
    logout() {
      localStorage.removeItem('token');
      this.$router.push('/login');
    }
  }
};
</script>