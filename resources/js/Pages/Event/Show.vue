<template>
  <div class="show container">
    <Header>
      <template #title>
        <h1 class="title">{{ event.title }}</h1>
        <time class="meta">{{ formatDate(event.start_date) }}</time>
      </template>
      <template #actions>
        <Link :href="`/events/${event.id}/edit`" class="btn small">Edit</Link>
      </template>
    </Header>

    <div class="content form-card">
      <p>{{ event.description }}</p>
    </div>
  </div>
</template>

<script setup>
import Header from '../Shared/Header.vue'
import { Link } from '@inertiajs/vue3'
const props = defineProps({ event: Object })

function formatDate(dt) {
  if (!dt) return ''
  return new Date(dt).toLocaleString()
}
</script>

<style scoped>
.form-card { max-width:720px; background:#fff; padding:1rem; border-radius:10px; box-shadow: 0 4px 14px rgba(2,6,23,0.06); border:1px solid #eef2f7; margin-top:1rem }
.title { margin:0 }
.meta { color:#6b7280; display:block; margin-top:.25rem }
</style>
