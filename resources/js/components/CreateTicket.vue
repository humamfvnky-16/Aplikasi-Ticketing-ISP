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
        <h2 class="text-2xl font-bold mb-4">Create New Ticket</h2>
        <form @submit.prevent="createTicket" class="bg-white shadow rounded-lg p-6">
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Customer</label>
            <select v-model="form.customer_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
              <option v-for="customer in customers" :key="customer.id" :value="customer.id">{{ customer.name }}</option>
            </select>
          </div>
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Title</label>
            <input v-model="form.title" type="text" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
          </div>
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <textarea v-model="form.description" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
          </div>
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Problem Type</label>
            <input v-model="form.problem_type" type="text" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
          </div>
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Priority</label>
            <select v-model="form.priority" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
              <option value="low">Low</option>
              <option value="medium">Medium</option>
              <option value="high">High</option>
              <option value="urgent">Urgent</option>
            </select>
          </div>
          <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Create Ticket</button>
        </form>
      </div>
    </main>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      form: {
        customer_id: '',
        title: '',
        description: '',
        problem_type: '',
        priority: 'medium'
      },
      customers: []
    };
  },
  async mounted() {
    // For simplicity, assume customers are fetched or hardcoded
    this.customers = [
      { id: 1, name: 'Customer 1' },
      { id: 2, name: 'Customer 2' }
    ];
  },
  methods: {
    async createTicket() {
      const token = localStorage.getItem('token');
      axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;

      try {
        await axios.post('/api/tickets', this.form);
        this.$router.push('/tickets');
      } catch (error) {
        console.error(error);
      }
    }
  }
};
</script>