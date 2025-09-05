

<script setup>
import DashboardLayout from '@/Layouts/DashboardLayout.vue'
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
  postData: Object,
})

const form = useForm({
  title: props.postData.title,
  content: props.postData.content,
})

function formSubmit(){
    form.put(route('post.update', props.postData.id))
}
</script>

<template>
  <DashboardLayout>
    <div class="max-w-md mx-auto bg-white shadow p-6 rounded">
      <h1 class="text-xl font-bold mb-4">Update Post Data</h1>
      <form @submit.prevent="formSubmit">
        <div class="mb-3">
          <label class="block mb-1 font-medium">Title</label>
          <input v-model="form.title" type="text" class="w-full border rounded px-3 py-2"/>
          <div v-if="form.errors.title" class="text-red-500 text-sm">
            {{ form.errors.title }}
          </div>
        </div>

        <div class="mb-3">
          <label class="block mb-1 font-medium">Content</label>
          <input v-model="form.content" type="text" class="w-full border rounded px-3 py-2"/>
          <div v-if="form.errors.content" class="text-red-500 text-sm">
            {{ form.errors.content }}
          </div>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
         :disabled="form.processing">Update</button>

      </form>
    </div>
  </DashboardLayout>
</template>