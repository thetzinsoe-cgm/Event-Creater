<template>
  <div class="min-h-screen bg-gradient-to-br from-pink-50 to-white">
    <Header :showBack="false">
      <template #title>
        <div class="flex items-center gap-2 animate-fade-in">
          <div class="w-10 h-10 bg-brand rounded-xl flex items-center justify-center text-white shadow-lg shadow-pink-200">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" x2="4" y1="22" y2="15"/></svg>
          </div>
          <h1 class="text-2xl font-bold tracking-tight text-slate-900">Evently</h1>
        </div>
      </template>
    </Header>

    <main class="container mx-auto px-4 py-12 max-w-4xl">
      <div class="text-center mb-16 animate-slide-up">
        <h2 class="text-5xl font-extrabold text-slate-900 mb-6 tracking-tight">
          Manage your events with <span class="text-brand">elegance.</span>
        </h2>
        <p class="text-xl text-slate-600 max-w-2xl mx-auto leading-relaxed">
          The most beautiful way to track, create, and manage your upcoming events.
          Everything you need in one pinky place.
        </p>
      </div>

      <div class="grid md:grid-cols-2 gap-8 animate-slide-up-delayed">
        <div class="card group hover:border-brand/50 transition-all duration-300 hover:shadow-xl hover:shadow-pink-100 cursor-pointer" @click="$inertia.visit('/events')">
          <div class="mb-6 w-14 h-14 bg-pink-100 text-brand rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
          </div>
          <h3 class="text-2xl font-bold mb-3 text-slate-900">View Events</h3>
          <p class="text-slate-600 mb-6">Browse through all your scheduled events and stay updated on what's coming next.</p>
          <Link href="/events" class="btn btn-secondary w-full group-hover:bg-brand group-hover:text-white transition-colors">
            Browse Events
          </Link>
        </div>

        <div class="card group hover:border-brand/50 transition-all duration-300 hover:shadow-xl hover:shadow-pink-100 cursor-pointer" @click="$inertia.visit('/events/create')">
          <div class="mb-6 w-14 h-14 bg-brand text-white rounded-2xl flex items-center justify-center shadow-lg shadow-pink-200 group-hover:scale-110 transition-transform duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
          </div>
          <h3 class="text-2xl font-bold mb-3 text-slate-900">Create New</h3>
          <p class="text-slate-600 mb-6">Ready to host something amazing? Start planning your next big event right now.</p>
          <Link href="/events/create" class="btn btn-primary w-full">
            Start Planning
          </Link>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import Header from '../Shared/Header.vue'
import { Link } from '@inertiajs/vue3'
</script>

<style scoped>
@reference "../../../css/app.css";

.animate-fade-in {
  animation: fadeIn 0.8s ease-out;
}

.animate-slide-up {
  animation: slideUp 0.8s ease-out;
}

.animate-slide-up-delayed {
  animation: slideUp 0.8s ease-out 0.2s both;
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
