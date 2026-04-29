<script setup lang="ts">
defineProps<{
  type?: 'success' | 'error' | 'warning' | 'info'
  message: string
}>()

const emit = defineEmits<{ close: [] }>()
</script>

<template>
  <div :class="['app-alert', `app-alert--${type ?? 'info'}`]" role="alert">
    <span>{{ message }}</span>
    <button class="app-alert__close" aria-label="Cerrar" @click="emit('close')">✕</button>
  </div>
</template>

<style scoped>
.app-alert {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.75rem 1rem;
  border-radius: 6px;
  margin-bottom: 1rem;
  font-size: 0.9rem;
}
.app-alert--success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
.app-alert--error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
.app-alert--warning { background: #fef9c3; color: #854d0e; border: 1px solid #fde047; }
.app-alert--info    { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }
.app-alert__close {
  background: none;
  border: none;
  cursor: pointer;
  font-size: 0.9rem;
  opacity: 0.7;
  padding: 0 0.25rem;
}
.app-alert__close:hover { opacity: 1; }
</style>
