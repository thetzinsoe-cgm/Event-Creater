<template>
  <div class="min-h-screen bg-slate-50/50">
    <Header>
      <template #title>
        <h1 class="text-xl font-bold text-slate-900">Events</h1>
      </template>
      <template #actions>
        <Link href="/events/create" class="btn btn-primary">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
          Create Event
        </Link>
      </template>
    </Header>

    <main class="container mx-auto px-4 py-8">
      <div class="mb-8 animate-fade-in">
        <div class="relative max-w-md">
          <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
          </span>
          <input
            v-model="query"
            placeholder="Search events..."
            class="w-full pl-10 pr-4 py-2 bg-white border border-pink-100 rounded-xl focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none transition-all shadow-sm"
          />
        </div>
      </div>

      <div v-if="!events || filtered.length === 0" class="text-center py-20 bg-white rounded-3xl border border-dashed border-pink-200 animate-fade-in">
        <div class="w-16 h-16 bg-pink-50 text-pink-300 rounded-full flex items-center justify-center mx-auto mb-4">
          <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="m9 16 2 2 4-4"/></svg>
        </div>
        <p class="text-slate-500 font-medium">No events found matching your search.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-slide-up">
        <div v-for="event in filtered" :key="event.id" class="card group hover:shadow-md transition-all">
          <div class="flex justify-between items-start mb-4">
            <div>
              <h2 class="text-xl font-bold text-slate-900 group-hover:text-brand transition-colors">{{ event.title }}</h2>
              <div class="flex items-center gap-1 text-sm text-slate-500 mt-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                {{ formatDate(event.start_date) }}
              </div>
            </div>
          </div>
          <p class="text-slate-600 line-clamp-2 mb-6 text-sm leading-relaxed">{{ event.description }}</p>
          <div class="flex items-center gap-2 pt-4 border-t border-slate-50">
            <Link :href="`/events/${event.id}`" class="btn btn-secondary flex-1 py-1.5 text-sm">View</Link>
            <Link :href="`/events/${event.id}/edit`" class="btn btn-secondary py-1.5 text-sm">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
            </Link>
            <button @click="confirmDelete(event.id)" class="btn bg-red-50 text-red-500 hover:bg-red-500 hover:text-white py-1.5 text-sm transition-colors border-none">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
            </button>
          </div>
        </div>
      </div>
    </main>

    <!-- Simple Delete Modal -->
    <div v-if="deletingId" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm animate-fade-in">
      <div class="bg-white rounded-3xl p-6 max-w-sm w-full shadow-2xl animate-slide-up border border-pink-50">
        <div class="w-12 h-12 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center mb-4">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
        </div>
        <h3 class="text-xl font-bold text-slate-900 mb-2">Delete Event?</h3>
        <p class="text-slate-600 mb-6">This action cannot be undone. Are you sure you want to remove this event?</p>
        <div class="flex gap-3">
          <button @click="executeDelete" class="btn bg-red-500 text-white hover:bg-red-600 flex-1 py-2.5 border-none">Delete</button>
          <button @click="deletingId = null" class="btn btn-secondary flex-1 py-2.5">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import Header from '../Shared/Header.vue'
import { Link } from '@inertiajs/vue3'

const props = defineProps({ events: { type: Array, default: () => [] } })
const events = ref(props.events || [])
const query = ref('')
const deletingId = ref(null)

const filtered = computed(() => {
  if (!query.value) return events.value
  const q = query.value.toLowerCase()
  return events.value.filter(e => (e.title || '').toLowerCase().includes(q) || (e.description||'').toLowerCase().includes(q))
})

function formatDate(dt) {
  if (!dt) return ''
  return new Date(dt).toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

function confirmDelete(id) {
  deletingId.value = id
}

function executeDelete() {
  if (!deletingId.value) return
  const id = deletingId.value
  router.delete(`/events/${id}`, {
    onSuccess: () => {
      events.value = events.value.filter(e => e.id !== id)
      deletingId.value = null
    },
    onFinish: () => {
      deletingId.value = null
    }
  })
}
</script>

<style scoped>
@reference "../../../css/app.css";

.animate-fade-in {
  animation: fadeIn 0.5s ease-out;
}

.animate-slide-up {
  animation: slideUp 0.6s ease-out both;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
