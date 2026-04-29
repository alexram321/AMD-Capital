<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useProspectosStore } from '@/stores/prospectos'
import ProspectoTable from '@/components/ProspectoTable.vue'
import AppAlert from '@/components/ui/AppAlert.vue'
import AppSpinner from '@/components/ui/AppSpinner.vue'
import AppIcon from '@/components/ui/AppIcon.vue'

const router = useRouter()
const store = useProspectosStore()

const alertMessage = ref('')
const alertType = ref<'success' | 'error'>('success')
const search = ref('')

const filtered = computed(() => {
  const q = search.value.toLowerCase().trim()
  if (!q) return store.prospectos
  return store.prospectos.filter(
    (p) =>
      p.nombre.toLowerCase().includes(q) ||
      p.telefono.includes(q) ||
      p.folio.includes(q) ||
      p.email.toLowerCase().includes(q),
  )
})

const stats = computed(() => ({
  total: store.prospectos.length,
  thisMonth: store.prospectos.filter((p) => {
    const d = new Date(p.registro)
    const now = new Date()
    return d.getMonth() === now.getMonth() && d.getFullYear() === now.getFullYear()
  }).length,
  totalEnganche: store.prospectos.reduce((acc, p) => acc + parseFloat(p.enganche || '0'), 0),
  totalEquipos: store.prospectos.reduce((acc, p) => acc + parseFloat(p.total_equipo || '0'), 0),
}))

onMounted(() => {
  store.fetchAll()
  const msg = router.currentRoute.value.query.msg as string | undefined
  if (msg === 'created') showAlert('Prospecto registrado correctamente.', 'success')
  if (msg === 'updated') showAlert('Prospecto actualizado correctamente.', 'success')
  if (msg === 'deleted') showAlert('Prospecto eliminado correctamente.', 'success')
})

function showAlert(message: string, type: 'success' | 'error') {
  alertMessage.value = message
  alertType.value = type
}

async function handleDelete(id: number) {
  if (!confirm('¿Confirma eliminar este prospecto?')) return
  try {
    await store.remove(id)
    showAlert('Prospecto eliminado correctamente.', 'success')
  } catch {
    showAlert('No se pudo eliminar el prospecto.', 'error')
  }
}

function fmt(n: number) {
  return new Intl.NumberFormat('es-MX', {
    style: 'currency',
    currency: 'MXN',
    maximumFractionDigits: 0,
  }).format(n)
}
</script>

<template>
  <div class="pv">
    <div class="pv__header">
      <div>
        <h1 class="pv__title">Prospectos</h1>
        <p class="pv__subtitle">Gestión de clientes potenciales AMD Capital</p>
      </div>
      <router-link :to="{ name: 'prospectos.create' }" class="btn btn--primary">
        <AppIcon name="plus" :size="16" />
        Nuevo Prospecto
      </router-link>
    </div>

    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-card__icon stat-card__icon--blue">
          <AppIcon name="users" :size="22" />
        </div>
        <div class="stat-card__body">
          <p class="stat-card__value">{{ stats.total }}</p>
          <p class="stat-card__label">Total prospectos</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-card__icon stat-card__icon--indigo">
          <AppIcon name="calendar" :size="22" />
        </div>
        <div class="stat-card__body">
          <p class="stat-card__value">{{ stats.thisMonth }}</p>
          <p class="stat-card__label">Registros este mes</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-card__icon stat-card__icon--green">
          <AppIcon name="currency-dollar" :size="22" />
        </div>
        <div class="stat-card__body">
          <p class="stat-card__value">{{ fmt(stats.totalEnganche) }}</p>
          <p class="stat-card__label">Total en enganches</p>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-card__icon stat-card__icon--slate">
          <AppIcon name="device-phone-mobile" :size="22" />
        </div>
        <div class="stat-card__body">
          <p class="stat-card__value">{{ fmt(stats.totalEquipos) }}</p>
          <p class="stat-card__label">Valor en equipos</p>
        </div>
      </div>
    </div>

    <AppAlert
      v-if="alertMessage"
      :type="alertType"
      :message="alertMessage"
      @close="alertMessage = ''"
    />

    <div class="table-card">
      <div class="table-card__header">
        <h2 class="table-card__title">Lista de Prospectos</h2>
        <div class="search-box">
          <AppIcon name="magnifying-glass" :size="16" class="search-box__icon" />
          <input
            v-model="search"
            type="text"
            placeholder="Buscar por nombre, teléfono o folio…"
            class="search-box__input"
          />
        </div>
      </div>

      <AppSpinner v-if="store.loading" />

      <ProspectoTable
        v-else
        :prospectos="filtered"
        @view="(id) => router.push({ name: 'prospectos.show', params: { id } })"
        @edit="(id) => router.push({ name: 'prospectos.edit', params: { id } })"
        @delete="handleDelete"
      />

      <div class="table-card__footer">
        <span class="table-card__count">
          Mostrando {{ filtered.length }} de {{ store.prospectos.length }} registros
        </span>
      </div>
    </div>
  </div>
</template>

<style scoped>
.pv { display: flex; flex-direction: column; gap: 1.5rem; width: 100%; }

.pv__header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
}
.pv__title { font-size: 1.5rem; font-weight: 700; color: #111827; letter-spacing: -0.01em; }
.pv__subtitle { font-size: 0.82rem; color: #6b7280; margin-top: 0.2rem; }

.stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; }

.stat-card {
  background: #fff;
  border-radius: 10px;
  padding: 1.25rem 1.5rem;
  display: flex;
  align-items: center;
  gap: 1rem;
  border: 1px solid #e5e7eb;
}
.stat-card__icon {
  width: 48px;
  height: 48px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.stat-card__icon--blue   { background: #eff6ff; color: #2563eb; }
.stat-card__icon--indigo { background: #eef2ff; color: #4f46e5; }
.stat-card__icon--green  { background: #f0fdf4; color: #16a34a; }
.stat-card__icon--slate  { background: #f8fafc; color: #475569; }
.stat-card__value { font-size: 1.35rem; font-weight: 700; color: #111827; line-height: 1.2; }
.stat-card__label { font-size: 0.75rem; color: #6b7280; margin-top: 0.2rem; font-weight: 500; }

.table-card {
  background: #fff;
  border-radius: 10px;
  border: 1px solid #e5e7eb;
  overflow: hidden;
}
.table-card__header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 1.5rem;
  border-bottom: 1px solid #f3f4f6;
  gap: 1rem;
  flex-wrap: wrap;
}
.table-card__title { font-size: 0.95rem; font-weight: 600; color: #111827; }
.table-card__footer {
  padding: 0.75rem 1.5rem;
  border-top: 1px solid #f3f4f6;
  background: #fafafa;
}
.table-card__count { font-size: 0.78rem; color: #9ca3af; }

.search-box {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  background: #f9fafb;
  border: 1px solid #e5e7eb;
  border-radius: 7px;
  padding: 0.45rem 0.85rem;
  min-width: 300px;
  transition: border-color 0.15s, box-shadow 0.15s;
}
.search-box:focus-within {
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
  background: #fff;
}
.search-box__icon { color: #9ca3af; flex-shrink: 0; }
.search-box__input {
  border: none;
  background: none;
  outline: none;
  font-size: 0.85rem;
  color: #374151;
  width: 100%;
}
.search-box__input::placeholder { color: #9ca3af; }

.btn {
  padding: 0.55rem 1.1rem;
  border-radius: 8px;
  border: none;
  cursor: pointer;
  font-size: 0.85rem;
  font-weight: 600;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  transition: opacity 0.15s, box-shadow 0.15s;
  white-space: nowrap;
}
.btn:hover { opacity: 0.88; }
.btn--primary {
  background: #2563eb;
  color: #fff;
  box-shadow: 0 1px 3px rgba(37,99,235,0.3);
}
.btn--primary:hover { box-shadow: 0 4px 12px rgba(37,99,235,0.35); }

@media (max-width: 1024px) { .stats-row { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 600px) {
  .stats-row { grid-template-columns: 1fr; }
  .pv__header { flex-direction: column; align-items: flex-start; }
  .search-box { min-width: 0; width: 100%; }
}
</style>
