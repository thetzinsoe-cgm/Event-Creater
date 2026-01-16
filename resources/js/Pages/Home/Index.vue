<template>
  <div class="home container">
    <Header :showBack="false">
      <template #title>
        <h1 class="home-title">Welcome</h1>
        <p class="home-lead">Choose an action:</p>
      </template>
      <template #actions></template>
    </Header>

    <div class="home-actions">
      <Link href="/events" class="btn">Show Events</Link>
      <Link href="/events/create" class="btn btn-primary">Create Event</Link>
    </div>
  </div>
</template>

<script setup>
import Header from '../Shared/Header.vue'
import { Link } from '@inertiajs/vue3'
</script>

<style scoped>
.home { padding: 1.25rem }
.home-title { font-size: 1.5rem; margin-bottom: .5rem }
.home-lead { color: #6b7280 }
.home-actions { margin-top: 1rem; display:flex; gap: .75rem }
.btn { padding: .5rem .75rem; border:1px solid #e5e7eb; border-radius:6px; text-decoration:none; color:inherit }
.btn-primary { background:#0ea5a4; color:white; border-color:transparent }
</style>
