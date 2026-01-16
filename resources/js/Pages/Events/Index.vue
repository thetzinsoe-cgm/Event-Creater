<template>
  <div class="events-page container">
    <Header>
      <template #title>
        <h1 class="events-title">Events</h1>
      </template>
      <template #actions>
        <Link href="/events/create" class="btn primary">Create Event</Link>
      </template>
    </Header>

    <div class="controls">
      <input v-model="query" placeholder="Search events" class="search" />
    </div>

    <div v-if="!events || filtered.length === 0" class="empty">No events found.</div>

    <div class="events-grid">
      <div v-for="event in filtered" :key="event.id" class="event-card">
        <div class="event-meta">
          <h2 class="event-title">{{ event.title }}</h2>
          <time class="event-date">{{ formatDate(event.start_date) }}</time>
        </div>
        <p class="event-desc">{{ event.description }}</p>
        <div class="event-actions">
          <Link :href="`/events/${event.id}`" class="btn small">View</Link>
          <Link :href="`/events/${event.id}/edit`" class="btn small">Edit</Link>
          <button @click="confirmDelete(event.id)" class="btn small danger">Delete</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import Header from '../Shared/Header.vue'
import { Link } from '@inertiajs/vue3'

const props = defineProps({ events: { type: Array, default: () => [] } })
const events = ref(props.events || [])
const query = ref('')

const filtered = computed(() => {
  if (!query.value) return events.value
  const q = query.value.toLowerCase()
  return events.value.filter(e => (e.title || '').toLowerCase().includes(q) || (e.description||'').toLowerCase().includes(q))
})

function formatDate(dt) {
  if (!dt) return ''
  const d = new Date(dt)
  return d.toLocaleString()
}

function confirmDelete(id) {
  if (!confirm('Delete this event?')) return
  Inertia.delete(`/events/${id}`)
}
</script>

<style scoped>
.events-page { padding: 1.25rem }
.events-title { font-size: 1.75rem; margin-bottom: 0.75rem }
.controls { padding: .75rem 0 }
.search { width:100%; max-width:420px; padding:.6rem .75rem; border:1px solid #e6edf3; border-radius:10px }
.events-grid { display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem }
.event-card { background: #fff; border-radius: 12px; padding: 1rem; box-shadow: 0 1px 4px rgba(2,6,23,0.06); border:1px solid #eef2f7; display:flex; flex-direction:column; justify-content:space-between }
.event-meta { margin-bottom:.5rem }
.event-title { font-size:1.1rem; margin:0 }
.event-date { color:#6b7280; font-size:0.875rem }
.event-desc { color:#374151; margin: .5rem 0 1rem 0 }
.event-actions { display:flex; gap:.5rem }
.btn { padding:.45rem .6rem; border-radius:8px; border:1px solid #e5e7eb; background:transparent; cursor:pointer; text-decoration:none; color:inherit }
.btn.small { font-size:0.9rem }
.btn.danger { background:#ef4444; color:white; border-color:transparent }
.btn.primary { background:#0ea5a4; color:white; border-color:transparent }
.btn:hover { transform:translateY(-1px); box-shadow:0 4px 12px rgba(2,6,23,0.06) }
.empty { color:#6b7280 }
</style>
