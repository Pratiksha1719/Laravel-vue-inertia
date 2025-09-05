<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue'
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'

defineProps({
  transactions: Array,
  filters: Object,
})

// Local refs for filters
const paymentMethod = ref('')
const status = ref('')

function applyFilters() {
  router.get('/transactions', {
    payment_method: paymentMethod.value,
    status: status.value,
  }, {
    preserveState: true,
    replace: true,
  })
}
</script>

<template>
  <DashboardLayout>
    <h1 class="text-2xl font-bold mb-4">Transactions</h1>

    <!-- Filters -->
    <div class="flex space-x-4 mb-4">
      <select v-model="paymentMethod" class="border p-2">
        <option value="">All Methods</option>
        <option value="Card">Card</option>
        <option value="Cash">Cash</option>
        <option value="UPI">UPI</option>
      </select>

      <select v-model="status" class="border p-2">
        <option value="">All Status</option>
        <option value="Pending">Pending</option>
        <option value="Completed">Completed</option>
      </select>

      <button @click="applyFilters" class="bg-blue-500 text-white px-4 py-2 rounded">
        Apply
      </button>
    </div>

    <!-- Table -->
    <table class="w-full border">
      <thead>
        <tr class="bg-gray-200">
          <th class="border px-4 py-2">ID</th>
          <th class="border px-4 py-2">Amount</th>
          <th class="border px-4 py-2">Payment Method</th>
          <th class="border px-4 py-2">Status</th>
          <th class="border px-4 py-2">Date</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="t in transactions" :key="t.id" class="bg-white">
          <td class="border px-4 py-2">{{ t.id }}</td>
          <td class="border px-4 py-2">{{ t.amount }}</td>
          <td class="border px-4 py-2">{{ t.payment_method }}</td>
          <td class="border px-4 py-2">{{ t.status }}</td>
          <td class="border px-4 py-2">{{ new Date(t.created_at).toLocaleString() }}</td>
        </tr>
      </tbody>
    </table>
  </DashboardLayout>
</template>
