<script setup>
import { Link } from "@inertiajs/vue3";
import { ref } from "vue";
const showPostMenu = ref(false);
</script>

<template>
  <div class="flex h-screen">
    <!-- Sidebar -->
    <aside class="w-60 bg-gray-800 text-white p-4">
      <h2 class="text-xl font-bold mb-6">My App</h2>
      <nav class="flex flex-col space-y-2">
        <Link :href="route('home')" class="px-2 py-1 rounded hover:bg-gray-700">
          Home
        </Link>
        <Link :href="route('transactions')" class="px-2 py-1 rounded hover:bg-gray-700">
          Transactions
        </Link>

         <Link :href="route('post.index')" class="px-2 py-1 rounded hover:bg-gray-700">
          Post
        </Link>
        


        
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 bg-gray-100">
      <slot />
    </main>
  </div>
</template>
