<script setup>
import DashboardLayout from "@/Layouts/DashboardLayout.vue";
import { ref } from "vue";
import { router } from "@inertiajs/vue3";
import { Link } from "@inertiajs/vue3";

const status = ref("");

function applyFilters() {
  router.get(
    route("post.index"),
    {
      status: status.value,
    },
    {
      preserveState: true,
      replace: true,
    }
  );
}

defineProps({
  postData: Array,
});

function confirmDelete(id) {
  if (confirm("Are you sure you want to delete this post?")) {
    router.delete(route("post.destroy", id));
  }
}
</script>

<template>
  <DashboardLayout>
    <h1 class="text-2xl font-bold mb-4">Post data</h1>

    <div class="flex space-x-4 mb-4">
      <select v-model="status" class="border p-2">
        <option value="">All Status</option>
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
      </select>

      <button @click="applyFilters" class="bg-blue-500 text-white px-4 py-2 rounded">
        Apply
      </button>
    </div>
    <div class="flex justify-end mb-4">
      <Link
        :href="route('post.create')"
        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
      >
        + Create Post
      </Link>
    </div>
    <!-- Table -->
    <table class="w-full border">
      <thead>
        <tr class="bg-gray-200">
          <th class="border px-4 py-2">Name</th>
          <th class="border px-4 py-2">Content</th>
          <th class="border px-4 py-2">Status</th>
          <th class="border px-4 py-2">Action</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="post in postData" :key="post.id" class="bg-white">
          <td class="border px-4 py-2">{{ post.title }}</td>
          <td class="border px-4 py-2">{{ post.content }}</td>
          <td class="border px-4 py-2">Active</td>
          <td class="border px-4 py-2 space-x-2">
            <!-- Edit Button -->

            <button
              class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-red-700"
              @click="$inertia.get(route('post.edit', post.id))"
            >
              Edit
            </button>
            &nbsp; &nbsp; &nbsp;

            <!-- Delete Button -->
            <button
              class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700"
              @click="confirmDelete(post.id)"
            >
              Delete
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </DashboardLayout>
</template>
