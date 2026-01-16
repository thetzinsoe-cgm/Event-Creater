<template>
  <header class="app-header">
    <div class="container header-inner">
      <div class="left">
        <button v-if="showBack" @click="back" class="back-btn">← Back</button>
        <slot name="title"></slot>
      </div>
      <div class="right">
        <slot name="actions"></slot>
      </div>
    </div>
  </header>
</template>

<script setup>
const props = defineProps({ showBack: { type: Boolean, default: true } })

function back() {
  if (window.history.length > 1) {
    window.history.back()
  } else {
    window.location.href = '/'
  }
}
</script>

<style scoped>
.app-header { border-bottom: 1px solid #eef2f7; background: linear-gradient(180deg, #ffffff, #fbfdfe); }
.header-inner { display:flex; align-items:center; justify-content:space-between; padding:0.75rem 1rem }
.left { display:flex; align-items:center; gap:0.75rem }
.back-btn { background:transparent; border:1px solid transparent; padding:.4rem .6rem; border-radius:8px; cursor:pointer; color:#374151 }
.back-btn:hover { background:#f8fafc }
.right { display:flex; gap:0.5rem; align-items:center }
</style>
