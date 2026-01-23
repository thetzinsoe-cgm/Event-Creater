<template>
  <div class="min-h-screen bg-slate-50/50">
    <Header>
      <template #title>
        <h1 class="text-xl font-bold text-slate-900">Edit Event</h1>
      </template>
    </Header>

    <main class="container mx-auto px-4 py-12 max-w-2xl">
      <div class="card animate-slide-up">
        <form @submit.prevent="submit" class="space-y-6">
          <div class="space-y-2">
            <label class="block font-semibold text-slate-700">Title</label>
            <input
              v-model="form.title"
              type="text"
              placeholder="What's the name of the event?"
              class="w-full px-4 py-2 border border-pink-100 rounded-xl focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none transition-all"
            />
            <p v-if="form.errors.title" class="text-red-500 text-sm mt-1">{{ form.errors.title }}</p>
          </div>

          <div class="space-y-2">
            <label class="block font-semibold text-slate-700">Start Date & Time</label>
            <input
              v-model="form.start_date"
              type="datetime-local"
              class="w-full px-4 py-2 border border-pink-100 rounded-xl focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none transition-all"
            />
            <p v-if="form.errors.start_date" class="text-red-500 text-sm mt-1">{{ form.errors.start_date }}</p>
          </div>

          <div class="space-y-2">
            <label class="block font-semibold text-slate-700">Description</label>
            <textarea
              v-model="form.description"
              rows="4"
              placeholder="Tell us more about the event..."
              class="w-full px-4 py-2 border border-pink-100 rounded-xl focus:ring-2 focus:ring-brand/20 focus:border-brand outline-none transition-all resize-none"
            ></textarea>
            <p v-if="form.errors.description" class="text-red-500 text-sm mt-1">{{ form.errors.description }}</p>
          </div>

          <div class="flex items-center gap-4 pt-4">
            <button
              type="submit"
              :disabled="form.processing"
              class="btn btn-primary flex-1"
            >
              <template v-if="form.processing">Saving...</template>
              <template v-else>Save Changes</template>
            </button>
            <Link href="/events" class="btn btn-secondary px-8">Cancel</Link>
          </div>
        </form>
      </div>
    </main>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'
import Header from '../Shared/Header.vue'
import { Link } from '@inertiajs/vue3'

const props = defineProps({ event: Object })

const form = useForm({
  title: props.event.title || '',
  start_date: props.event.start_date ? props.event.start_date.replace(' ', 'T').substring(0, 16) : '',
  description: props.event.description || '',
})

function submit() {
  form.put(`/events/${props.event.id}`)
}
</script>

<style scoped>
@reference "../../../css/app.css";

.animate-slide-up {
  animation: slideUp 0.6s ease-out;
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
