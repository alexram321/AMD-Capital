<script setup lang="ts">
import AppIcon from '@/components/ui/AppIcon.vue'
import type { Prospecto } from '@/types'

defineProps<{ prospectos: Prospecto[] }>()

const emit = defineEmits<{
  view: [id: number]
  edit: [id: number]
  delete: [id: number]
}>()

function fmt(value: string): string {
  return new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(
    parseFloat(value),
  )
}

function initials(nombre: string): string {
  return nombre
    .split(' ')
    .slice(0, 2)
    .map((n) => n[0])
    .join('')
    .toUpperCase()
}

const palette = ['#2563eb','#4f46e5','#7c3aed','#db2777','#0891b2','#059669','#d97706','#dc2626']

function avatarColor(id: number): string {
  return palette[id % palette.length] ?? '#2563eb'
}
</script>

<template>
  <div class="pt-wrap">
    <table class="pt">
      <thead>
        <tr>
          <th>Prospecto</th>
          <th>Teléfono</th>
          <th>Fecha apertura</th>
          <th>Enganche</th>
          <th>Total equipo</th>
          <th>Folio</th>
          <th class="th-actions">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-if="prospectos.length === 0">
          <td colspan="7" class="pt-empty">
            <AppIcon name="document-text" :size="32" class="pt-empty__icon" />
            <p>No hay prospectos registrados.</p>
          </td>
        </tr>
        <tr v-for="p in prospectos" :key="p.id">
          <td class="td-name">
            <div class="avatar" :style="{ background: avatarColor(p.id) }">
              {{ initials(p.nombre) }}
            </div>
            <div class="name-stack">
              <span class="name-main">{{ p.nombre }}</span>
              <span class="name-sub">{{ p.email || '—' }}</span>
            </div>
          </td>
          <td class="td-mono">{{ p.telefono }}</td>
          <td class="td-mono">{{ p.apertura }}</td>
          <td class="td-mono">{{ fmt(p.enganche) }}</td>
          <td class="td-bold">{{ fmt(p.total_equipo) }}</td>
          <td><span class="folio-chip">{{ p.folio }}</span></td>
          <td class="td-actions">
            <button class="act-btn act-btn--view" @click="emit('view', p.id)">
              <AppIcon name="document-text" :size="14" /> Ver
            </button>
            <button class="act-btn act-btn--edit" @click="emit('edit', p.id)">
              <AppIcon name="pencil" :size="14" /> Editar
            </button>
            <button class="act-btn act-btn--delete" title="Eliminar" @click="emit('delete', p.id)">
              <AppIcon name="trash" :size="14" />
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<style scoped>
.pt-wrap { overflow-x: auto; width: 100%; }

.pt {
  width: 100%;
  border-collapse: collapse;
  font-size: 0.85rem;
}

.pt thead tr {
  background: #f8fafc;
  border-bottom: 1px solid #e5e7eb;
}
.pt th {
  padding: 0.75rem 1.25rem;
  text-align: left;
  font-size: 0.72rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: #6b7280;
  white-space: nowrap;
}
.th-actions { text-align: right; }

.pt tbody tr {
  border-bottom: 1px solid #f3f4f6;
  transition: background 0.1s;
}
.pt tbody tr:hover { background: #f9fafb; }
.pt tbody tr:last-child { border-bottom: none; }
.pt td { padding: 0.85rem 1.25rem; vertical-align: middle; color: #374151; }

.td-name { display: flex; align-items: center; gap: 0.75rem; min-width: 200px; }
.avatar {
  width: 34px;
  height: 34px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.72rem;
  font-weight: 700;
  color: #fff;
  flex-shrink: 0;
}
.name-stack { display: flex; flex-direction: column; min-width: 0; }
.name-main { font-weight: 600; color: #111827; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.name-sub  { font-size: 0.75rem; color: #9ca3af; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

.td-mono { font-variant-numeric: tabular-nums; white-space: nowrap; }
.td-bold { font-weight: 600; color: #111827; font-variant-numeric: tabular-nums; }

.folio-chip {
  background: #eff6ff;
  color: #1d4ed8;
  padding: 0.18rem 0.6rem;
  border-radius: 20px;
  font-size: 0.72rem;
  font-weight: 600;
  white-space: nowrap;
}

.pt-empty {
  padding: 3rem !important;
  text-align: center;
  color: #9ca3af;
  font-size: 0.88rem;
}
.pt-empty__icon { margin: 0 auto 0.75rem; display: block; color: #d1d5db; }

.td-actions { display: flex; justify-content: flex-end; gap: 0.35rem; align-items: center; }

.act-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.3rem;
  padding: 0.3rem 0.65rem;
  border-radius: 6px;
  border: 1px solid transparent;
  cursor: pointer;
  font-size: 0.78rem;
  font-weight: 500;
  transition: background 0.15s, border-color 0.15s;
  white-space: nowrap;
}
.act-btn--view   { background: #f3f4f6; color: #374151; border-color: #e5e7eb; }
.act-btn--view:hover { background: #e5e7eb; }
.act-btn--edit   { background: #eff6ff; color: #1d4ed8; border-color: #dbeafe; }
.act-btn--edit:hover { background: #dbeafe; }
.act-btn--delete { background: #fef2f2; color: #dc2626; border-color: #fecaca; padding: 0.3rem 0.45rem; }
.act-btn--delete:hover { background: #fecaca; }
</style>
