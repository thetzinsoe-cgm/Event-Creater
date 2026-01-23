<template>
  <div class="min-h-screen bg-slate-50/50">
    <Header>
      <template #title>
        <div class="flex flex-col">
          <h1 class="text-xl font-bold text-slate-900 leading-tight">{{ event.title }}</h1>
          <div class="flex items-center gap-1 text-sm text-slate-500">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            {{ formatDate(event.start_date) }}
          </div>
        </div>
      </template>
      <template #actions>
        <div class="flex items-center gap-2">
          <Link :href="`/events/${event.id}/edit`" class="btn btn-secondary py-1.5 px-4 text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1.5"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
            Edit
          </Link>
          <button @click="confirmDelete" class="btn bg-red-50 text-red-500 hover:bg-red-500 hover:text-white py-1.5 px-4 text-sm transition-colors border-none">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1.5"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
            Delete
          </button>
        </div>
      </template>
    </Header>

    <main class="container mx-auto px-4 py-12 max-w-3xl">
      <div class="card animate-slide-up bg-white p-8 rounded-3xl shadow-sm border border-pink-50">
        <div class="prose prose-slate max-w-none">
          <h3 class="text-lg font-bold text-slate-800 mb-4 border-b border-pink-50 pb-2">Description</h3>
          <p class="text-slate-600 whitespace-pre-wrap leading-relaxed">{{ event.description || 'No description provided.' }}</p>
        </div>
      </div>
    </main>

    <!-- Simple Delete Modal -->
    <div v-if="showDeleteModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm animate-fade-in">
      <div class="bg-white rounded-3xl p-6 max-w-sm w-full shadow-2xl animate-slide-up border border-pink-50">
        <div class="w-12 h-12 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center mb-4">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
        </div>
        <h3 class="text-xl font-bold text-slate-900 mb-2">Delete Event?</h3>
        <p class="text-slate-600 mb-6">This action cannot be undone. Are you sure you want to remove this event?</p>
        <div class="flex gap-3">
          <button @click="executeDelete" class="btn bg-red-500 text-white hover:bg-red-600 flex-1 py-2.5 border-none">Delete</button>
          <button @click="showDeleteModal = false" class="btn btn-secondary flex-1 py-2.5">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'
import Header from '../Shared/Header.vue'
import { Link } from '@inertiajs/vue3'

const props = defineProps({ event: Object })
const showDeleteModal = ref(false)

function formatDate(dt) {
  if (!dt) return ''
  return new Date(dt).toLocaleDateString('en-US', {
    month: 'long',
    day: 'numeric',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

function confirmDelete() {
  showDeleteModal.value = true
}

function executeDelete() {
  router.delete(`/events/${props.event.id}`)
}
</script>

<style scoped>
@reference "../../../css/app.css";

.animate-fade-in {
  animation: fadeIn 0.3s ease-out;
}

.animate-slide-up {
  animation: slideUp 0.6s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
