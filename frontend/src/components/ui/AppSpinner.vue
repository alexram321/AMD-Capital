<template>
  <div class="spinner" role="status" aria-label="Cargando…">
    <div class="spinner__ring" />
  </div>
</template>

<style scoped>
.spinner {
  display: flex;
  justify-content: center;
  padding: 2rem;
}
.spinner__ring {
  width: 40px;
  height: 40px;
  border: 4px solid #e5e7eb;
  border-top-color: #3b82f6;
  border-radius: 50%;
  animation: spin 0.75s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }
</style>
