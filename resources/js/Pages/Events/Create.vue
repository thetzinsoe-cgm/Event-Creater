<template>
  <div class="create container">
    <Header>
      <template #title>
        <h1>Create Event</h1>
      </template>
      <template #actions></template>
    </Header>

    <form @submit.prevent="submit" class="form-card">
      <div class="field">
        <label>Title</label>
        <input v-model="form.title" type="text" />
        <p v-if="form.errors.title" class="error">{{ form.errors.title }}</p>
      </div>

      <div class="field">
        <label>Start Date</label>
        <input v-model="form.start_date" type="datetime-local" />
        <p v-if="form.errors.start_date" class="error">{{ form.errors.start_date }}</p>
      </div>

      <div class="field">
        <label>Description</label>
        <textarea v-model="form.description"></textarea>
        <p v-if="form.errors.description" class="error">{{ form.errors.description }}</p>
      </div>

      <div class="actions">
        <button type="submit" :disabled="form.processing" class="btn primary">Create</button>
        <Link href="/" class="btn">Cancel</Link>
      </div>
    </form>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'
import Header from '../Shared/Header.vue'
import { Link } from '@inertiajs/vue3'

const form = useForm({ title: '', start_date: '', description: '' })

function submit() {
  form.post('/events')
}
</script>

<style scoped>
.create { padding: 1.25rem }
.form-card { max-width:720px; background:#fff; padding:1rem; border-radius:10px; box-shadow: 0 4px 14px rgba(2,6,23,0.06); border:1px solid #eef2f7 }
.field { margin-bottom: .75rem }
.field label { display:block; font-weight:600; margin-bottom:.25rem }
.field input, .field textarea { width:100%; padding:.6rem; border:1px solid #e5e7eb; border-radius:8px }
.actions { margin-top: 1rem; display:flex; gap:.5rem }
.error { color:#dc2626; font-size:.9rem }
.btn { padding:.5rem .75rem; border-radius:8px; border:1px solid #e5e7eb; background:transparent; text-decoration:none; color:inherit }
.btn.primary { background:#0ea5a4; color:white; border-color:transparent }
.cancel { align-self:center }
</style>
