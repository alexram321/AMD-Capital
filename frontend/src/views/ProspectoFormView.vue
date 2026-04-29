<script setup lang="ts">
import { computed, onMounted, reactive, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useProspectosStore } from '@/stores/prospectos'
import { useCatalogsStore } from '@/stores/catalogs'
import { prospectosApi } from '@/api/prospectos'
import AppAlert from '@/components/ui/AppAlert.vue'
import AppIcon from '@/components/ui/AppIcon.vue'
import AppSpinner from '@/components/ui/AppSpinner.vue'
import type { ApiValidationError, ProspectoPayload } from '@/types'
import axios from 'axios'

const route = useRoute()
const router = useRouter()
const store = useProspectosStore()
const catalogs = useCatalogsStore()

const recordId = computed(() => (route.params.id ? Number(route.params.id) : null))
const isEdit   = computed(() => route.name === 'prospectos.edit')
const isView   = computed(() => route.name === 'prospectos.show')
const isCreate = computed(() => route.name === 'prospectos.create')
const folio    = computed(() => recordId.value ? String(recordId.value).padStart(5, '0') : 'Nuevo')
const modeLabel = computed(() => isCreate.value ? 'Nuevo Prospecto' : isEdit.value ? 'Editar Prospecto' : 'Detalle de Prospecto')

const form = reactive<ProspectoPayload>({
  nombre: '', telefono: '', direccion: '', ciudad_id: 0, estado_id: 0,
  referencia: '', email: '', equipo_id: null, plazo_id: 0,
  apertura: new Date().toISOString().slice(0, 10), enganche: '', total_equipo: '',
})

const errors      = ref<Record<string, string>>({})
const alertMsg    = ref('')
const alertType   = ref<'success' | 'error'>('success')
const submitting  = ref(false)
const loadingRec  = ref(false)

const selectedEstado = computed(() => catalogs.estados.find((e) => e.id === form.estado_id))

watch(() => form.estado_id, async (newId) => {
  form.ciudad_id = 0
  const e = catalogs.estados.find((es) => es.id === newId)
  if (e) await catalogs.loadCiudades(e.c_estado)
})

onMounted(async () => {
  await Promise.all([catalogs.loadEstados(), catalogs.loadPlazos(), catalogs.loadEquipos()])

  if (recordId.value) {
    loadingRec.value = true
    try {
      await store.fetchById(recordId.value)
      const p = store.current!
      Object.assign(form, {
        nombre: p.nombre, telefono: p.telefono, direccion: p.direccion,
        ciudad_id: p.ciudad_id, estado_id: p.estado_id, referencia: p.referencia,
        email: p.email, equipo_id: p.equipo_id, plazo_id: p.plazo_id,
        apertura: p.apertura, enganche: p.enganche, total_equipo: p.total_equipo,
      })
      const e = catalogs.estados.find((es) => es.id === p.estado_id)
      if (e) await catalogs.loadCiudades(e.c_estado)
    } finally {
      loadingRec.value = false
    }
  }
})

function validateOnClient(): boolean {
  const e: Record<string, string> = {}
  if (form.nombre.trim().length < 5)          e.nombre       = 'El nombre debe tener al menos 5 caracteres.'
  if (!/^\d{10}$/.test(form.telefono))         e.telefono     = 'El teléfono debe tener exactamente 10 dígitos.'
  if (form.referencia && !/^\d{10}$/.test(form.referencia)) e.referencia = 'El teléfono de referencia debe tener 10 dígitos.'
  if (form.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) e.email = 'El correo electrónico no es válido.'
  if (!form.plazo_id)                          e.plazo_id     = 'Debe seleccionar un plazo.'
  if (!form.estado_id)                         e.estado_id    = 'Debe seleccionar un estado.'
  if (!form.ciudad_id)                         e.ciudad_id    = 'Debe seleccionar una ciudad.'
  if (!form.apertura)                          e.apertura     = 'La fecha de apertura es obligatoria.'
  if (!form.enganche || isNaN(parseFloat(form.enganche)))         e.enganche     = 'El enganche es obligatorio y debe ser numérico.'
  if (!form.total_equipo || isNaN(parseFloat(form.total_equipo))) e.total_equipo = 'El total del equipo es obligatorio y debe ser numérico.'
  errors.value = e
  return Object.keys(e).length === 0
}

async function checkNombreDuplicate(): Promise<boolean> {
  const { exists } = await prospectosApi.checkNombre(form.nombre.trim(), recordId.value ?? undefined)
  if (exists) errors.value.nombre = 'Este nombre ya está registrado. Favor de validar.'
  return !exists
}

async function handleSubmit() {
  if (!validateOnClient()) return
  if (!(await checkNombreDuplicate())) return

  submitting.value = true
  try {
    if (isCreate.value) {
      await store.create(form)
      router.push({ name: 'prospectos.index', query: { msg: 'created' } })
    } else if (isEdit.value && recordId.value) {
      await store.update(recordId.value, form)
      router.push({ name: 'prospectos.index', query: { msg: 'updated' } })
    }
  } catch (err) {
    if (axios.isAxiosError(err) && err.response?.status === 422) {
      const data = err.response.data as ApiValidationError
      errors.value = Object.fromEntries(Object.entries(data.errors).map(([f, m]) => [f, m[0] ?? '']))
    } else {
      alertMsg.value = 'Ocurrió un error al guardar. Intente de nuevo.'
      alertType.value = 'error'
    }
  } finally {
    submitting.value = false
  }
}

function onlyDigits(e: KeyboardEvent) {
  if (!/[\d]/.test(e.key) && !['Backspace','Tab','ArrowLeft','ArrowRight','Delete'].includes(e.key)) e.preventDefault()
}
function onlyNumeric(e: KeyboardEvent) {
  if (!/[\d.,]/.test(e.key) && !['Backspace','Tab','ArrowLeft','ArrowRight','Delete'].includes(e.key)) e.preventDefault()
}
</script>

<template>
  <div class="pf">
    <!-- Page header -->
    <div class="pf__header">
      <div class="pf__header-left">
        <router-link :to="{ name: 'prospectos.index' }" class="pf__back">
          <AppIcon name="arrow-left" :size="14" /> Prospectos
        </router-link>
        <div class="pf__breadcrumb">
          <span>{{ modeLabel }}</span>
          <span v-if="!isCreate" class="pf__folio-badge">Folio {{ folio }}</span>
        </div>
      </div>
      <div v-if="!isView" class="pf__header-actions">
        <router-link :to="{ name: 'prospectos.index' }" class="btn btn--ghost">Cancelar</router-link>
        <button class="btn btn--primary" :disabled="submitting" @click="handleSubmit">
          <span v-if="submitting">Guardando…</span>
          <span v-else>{{ isCreate ? 'Guardar Prospecto' : 'Guardar Cambios' }}</span>
        </button>
      </div>
      <router-link v-else :to="{ name: 'prospectos.edit', params: { id: recordId! } }" class="btn btn--primary">
        Editar
      </router-link>
    </div>

    <AppAlert v-if="alertMsg" :type="alertType" :message="alertMsg" @close="alertMsg = ''" />
    <AppSpinner v-if="loadingRec" />

    <template v-else>
      <form class="pf__grid" novalidate @submit.prevent="handleSubmit">

        <!-- LEFT column -->
        <div class="pf__col">

          <!-- Sección: Datos del Prospecto -->
          <div class="section-card">
            <h3 class="section-card__title">
              <AppIcon name="user-circle" :size="16" /> Datos del Prospecto
            </h3>
            <div class="field-grid">
              <div class="field field--full">
                <label class="label label--required" for="nombre">Nombre completo</label>
                <input id="nombre" v-model.trim="form.nombre" type="text" class="input" :class="{'input--error': errors.nombre}" maxlength="100" :disabled="isView" />
                <p v-if="errors.nombre" class="err">{{ errors.nombre }}</p>
              </div>
              <div class="field">
                <label class="label label--required" for="telefono">Teléfono</label>
                <input id="telefono" v-model="form.telefono" type="text" class="input" :class="{'input--error': errors.telefono}" maxlength="10" placeholder="10 dígitos" :disabled="isView" @keydown="onlyDigits" />
                <p v-if="errors.telefono" class="err">{{ errors.telefono }}</p>
              </div>
              <div class="field">
                <label class="label" for="referencia">Teléfono Referencia</label>
                <input id="referencia" v-model="form.referencia" type="text" class="input" :class="{'input--error': errors.referencia}" maxlength="10" placeholder="10 dígitos" :disabled="isView" @keydown="onlyDigits" />
                <p v-if="errors.referencia" class="err">{{ errors.referencia }}</p>
              </div>
              <div class="field field--full">
                <label class="label" for="email">Correo electrónico</label>
                <input id="email" v-model.trim="form.email" type="email" class="input" :class="{'input--error': errors.email}" maxlength="100" placeholder="ejemplo@correo.com" :disabled="isView" />
                <p v-if="errors.email" class="err">{{ errors.email }}</p>
              </div>
              <div class="field field--full">
                <label class="label" for="direccion">Dirección</label>
                <input id="direccion" v-model.trim="form.direccion" type="text" class="input" maxlength="100" :disabled="isView" />
              </div>
            </div>
          </div>

          <!-- Sección: Ubicación -->
          <div class="section-card">
            <h3 class="section-card__title">
              <AppIcon name="map-pin" :size="16" /> Ubicación
            </h3>
            <div class="field-grid">
              <div class="field">
                <label class="label label--required" for="estado_id">Estado</label>
                <select id="estado_id" v-model.number="form.estado_id" class="input" :class="{'input--error': errors.estado_id}" :disabled="isView">
                  <option :value="0">— Seleccione —</option>
                  <option v-for="e in catalogs.estados" :key="e.id" :value="e.id">{{ e.descripcion }}</option>
                </select>
                <p v-if="errors.estado_id" class="err">{{ errors.estado_id }}</p>
              </div>
              <div class="field">
                <label class="label label--required" for="ciudad_id">Ciudad</label>
                <select id="ciudad_id" v-model.number="form.ciudad_id" class="input" :class="{'input--error': errors.ciudad_id}" :disabled="isView || !selectedEstado">
                  <option :value="0">— Seleccione —</option>
                  <option v-for="c in catalogs.ciudades" :key="c.id" :value="c.id">{{ c.descripcion }}</option>
                </select>
                <p v-if="errors.ciudad_id" class="err">{{ errors.ciudad_id }}</p>
              </div>
            </div>
          </div>

        </div>

        <!-- RIGHT column -->
        <div class="pf__col">

          <!-- Sección: Financiamiento -->
          <div class="section-card">
            <h3 class="section-card__title">
              <AppIcon name="credit-card" :size="16" /> Financiamiento
            </h3>
            <div class="field-grid">
              <div class="field">
                <label class="label label--required" for="apertura">Fecha de apertura</label>
                <input id="apertura" v-model="form.apertura" type="date" class="input" :class="{'input--error': errors.apertura}" :disabled="isView" :max="new Date().toISOString().slice(0,10)" />
                <p v-if="errors.apertura" class="err">{{ errors.apertura }}</p>
              </div>
              <div class="field">
                <label class="label label--required" for="plazo_id">Plazo</label>
                <select id="plazo_id" v-model.number="form.plazo_id" class="input" :class="{'input--error': errors.plazo_id}" :disabled="isView">
                  <option :value="0">— Seleccione —</option>
                  <option v-for="p in catalogs.plazos" :key="p.id" :value="p.id">{{ p.descripcion }}</option>
                </select>
                <p v-if="errors.plazo_id" class="err">{{ errors.plazo_id }}</p>
              </div>
              <div class="field">
                <label class="label label--required" for="enganche">Enganche ($)</label>
                <input id="enganche" v-model="form.enganche" type="text" class="input" :class="{'input--error': errors.enganche}" maxlength="12" placeholder="0.00" :disabled="isView" @keydown="onlyNumeric" />
                <p v-if="errors.enganche" class="err">{{ errors.enganche }}</p>
              </div>
              <div class="field">
                <label class="label label--required" for="total_equipo">Total equipo ($)</label>
                <input id="total_equipo" v-model="form.total_equipo" type="text" class="input" :class="{'input--error': errors.total_equipo}" maxlength="12" placeholder="0.00" :disabled="isView" @keydown="onlyNumeric" />
                <p v-if="errors.total_equipo" class="err">{{ errors.total_equipo }}</p>
              </div>
            </div>

            <!-- Summary box when values are entered -->
            <div v-if="form.enganche && form.total_equipo && !isNaN(parseFloat(form.enganche))" class="finance-summary">
              <div class="finance-summary__row">
                <span>Total equipo</span>
                <strong>{{ new Intl.NumberFormat('es-MX',{style:'currency',currency:'MXN'}).format(parseFloat(form.total_equipo||'0')) }}</strong>
              </div>
              <div class="finance-summary__row">
                <span>Enganche</span>
                <strong>− {{ new Intl.NumberFormat('es-MX',{style:'currency',currency:'MXN'}).format(parseFloat(form.enganche||'0')) }}</strong>
              </div>
              <div class="finance-summary__row finance-summary__row--total">
                <span>Financiamiento</span>
                <strong>{{ new Intl.NumberFormat('es-MX',{style:'currency',currency:'MXN'}).format(Math.max(0, parseFloat(form.total_equipo||'0') - parseFloat(form.enganche||'0'))) }}</strong>
              </div>
            </div>
          </div>

          <!-- Sección: Equipo -->
          <div class="section-card">
            <h3 class="section-card__title">
              <AppIcon name="device-phone-mobile" :size="16" /> Equipo
            </h3>
            <div class="field-grid">
              <div class="field field--full">
                <label class="label" for="equipo_id">Modelo de equipo</label>
                <select id="equipo_id" v-model.number="form.equipo_id" class="input" :disabled="isView">
                  <option :value="null">— Sin equipo asignado —</option>
                  <option v-for="e in catalogs.equipos" :key="e.id" :value="e.id">{{ e.descripcion }}</option>
                </select>
              </div>
            </div>
          </div>

        </div>
      </form>
    </template>
  </div>
</template>

<style scoped>
.pf { display: flex; flex-direction: column; gap: 1.5rem; }

/* Header */
.pf__header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
  flex-wrap: wrap;
}
.pf__header-left { display: flex; flex-direction: column; gap: 0.35rem; }
.pf__back {
  font-size: 0.82rem;
  color: #6b7280;
  text-decoration: none;
  display: flex;
  align-items: center;
  gap: 0.3rem;
}
.pf__back:hover { color: #3b82f6; }
.pf__breadcrumb { display: flex; align-items: center; gap: 0.75rem; }
.pf__breadcrumb span { font-size: 1.4rem; font-weight: 700; color: #111827; }
.pf__folio-badge {
  background: #eff6ff;
  color: #1d4ed8;
  font-size: 0.78rem !important;
  font-weight: 600 !important;
  padding: 0.2rem 0.65rem;
  border-radius: 20px;
}
.pf__header-actions { display: flex; gap: 0.5rem; align-items: center; }

/* Two-column grid */
.pf__grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.25rem;
  align-items: start;
}
.pf__col { display: flex; flex-direction: column; gap: 1.25rem; }

/* Section cards */
.section-card {
  background: #fff;
  border-radius: 12px;
  border: 1px solid #e5e7eb;
  box-shadow: 0 1px 3px rgba(0,0,0,0.04);
  padding: 1.5rem;
}
.section-card__title {
  font-size: 0.9rem;
  font-weight: 600;
  color: #374151;
  margin-bottom: 1.25rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding-bottom: 0.75rem;
  border-bottom: 1px solid #f3f4f6;
}
.section-card__icon { font-size: 1rem; }

/* Fields */
.field-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}
.field { display: flex; flex-direction: column; gap: 0.3rem; }
.field--full { grid-column: 1 / -1; }

.label { font-size: 0.8rem; font-weight: 600; color: #374151; }
.label--required::before { content: '* '; color: #ef4444; }

.input {
  padding: 0.55rem 0.85rem;
  border: 1.5px solid #e5e7eb;
  border-radius: 8px;
  font-size: 0.88rem;
  color: #111827;
  background: #fff;
  width: 100%;
  transition: border-color 0.15s, box-shadow 0.15s;
}
.input:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.12); }
.input:disabled { background: #f9fafb; color: #9ca3af; cursor: not-allowed; border-color: #f3f4f6; }
.input--error { border-color: #ef4444; }
.input--error:focus { box-shadow: 0 0 0 3px rgba(239,68,68,0.12); }
.err { font-size: 0.75rem; color: #ef4444; }

/* Finance summary */
.finance-summary {
  margin-top: 1rem;
  background: #f8fafc;
  border-radius: 8px;
  padding: 0.85rem 1rem;
  display: flex;
  flex-direction: column;
  gap: 0.4rem;
  border: 1px solid #e2e8f0;
}
.finance-summary__row {
  display: flex;
  justify-content: space-between;
  font-size: 0.82rem;
  color: #6b7280;
}
.finance-summary__row--total {
  border-top: 1px solid #e2e8f0;
  padding-top: 0.4rem;
  margin-top: 0.1rem;
  font-size: 0.9rem;
  color: #111827;
  font-weight: 600;
}
.finance-summary__row--total strong { color: #059669; }

/* Buttons */
.btn {
  padding: 0.55rem 1.1rem;
  border-radius: 8px;
  border: none;
  cursor: pointer;
  font-size: 0.875rem;
  font-weight: 600;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  transition: opacity 0.15s, transform 0.1s;
  white-space: nowrap;
}
.btn:disabled { opacity: 0.55; cursor: not-allowed; }
.btn:hover:not(:disabled) { opacity: 0.88; transform: translateY(-1px); }
.btn--primary { background: linear-gradient(135deg, #3b82f6, #6366f1); color: #fff; box-shadow: 0 2px 8px rgba(59,130,246,0.3); }
.btn--ghost   { background: transparent; color: #6b7280; border: 1.5px solid #e5e7eb; }

@media (max-width: 900px) {
  .pf__grid { grid-template-columns: 1fr; }
}
@media (max-width: 600px) {
  .field-grid { grid-template-columns: 1fr; }
  .pf__header { flex-direction: column; align-items: flex-start; }
}
</style>
