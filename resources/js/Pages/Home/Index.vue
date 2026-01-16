<template>
  <div class="home container">
    <h1 class="home-title">Welcome</h1>
    <p class="home-lead">Choose an action:</p>

    <div class="home-actions">
      <a href="/events" class="btn">Show Events</a>
      <a href="/events/create" class="btn btn-primary">Create Event</a>
    </div>
  </div>
</template>

<script setup>
</script>

<style scoped>
.home { padding: 1.25rem }
.home-title { font-size: 1.5rem; margin-bottom: .5rem }
.home-lead { color: #6b7280 }
.home-actions { margin-top: 1rem; display:flex; gap: .75rem }
.btn { padding: .5rem .75rem; border:1px solid #e5e7eb; border-radius:6px; text-decoration:none; color:inherit }
.btn-primary { background:#0ea5a4; color:white; border-color:transparent }
</style>
