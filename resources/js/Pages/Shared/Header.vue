<template>
  <header class="app-header">
    <div class="container mx-auto header-inner">
      <div class="left">
        <button v-if="showBack" @click="back" class="back-btn">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
          Back
        </button>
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
@reference "../../../css/app.css";

.app-header {
  @apply sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-pink-100;
}
.header-inner {
  @apply flex items-center justify-between px-4 py-3;
}
.left {
  @apply flex items-center gap-4;
}
.back-btn {
  @apply flex items-center gap-1 text-slate-600 hover:text-brand transition-colors font-medium cursor-pointer;
}
.right {
  @apply flex items-center gap-2;
}
</style>
