import { defineStore } from 'pinia'
import { ref } from 'vue'
import { prospectosApi } from '@/api/prospectos'
import type { Prospecto, ProspectoPayload } from '@/types'

export const useProspectosStore = defineStore('prospectos', () => {
  const prospectos = ref<Prospecto[]>([])
  const current = ref<Prospecto | null>(null)
  const loading = ref(false)

  async function fetchAll() {
    loading.value = true
    try {
      prospectos.value = await prospectosApi.getAll()
    } finally {
      loading.value = false
    }
  }

  async function fetchById(id: number) {
    loading.value = true
    try {
      current.value = await prospectosApi.getById(id)
    } finally {
      loading.value = false
    }
  }

  async function create(payload: ProspectoPayload): Promise<Prospecto> {
    const created = await prospectosApi.create(payload)
    prospectos.value.unshift(created)
    return created
  }

  async function update(id: number, payload: ProspectoPayload): Promise<Prospecto> {
    const updated = await prospectosApi.update(id, payload)
    const index = prospectos.value.findIndex((p) => p.id === id)
    if (index !== -1) prospectos.value[index] = updated
    current.value = updated
    return updated
  }

  async function remove(id: number) {
    await prospectosApi.delete(id)
    prospectos.value = prospectos.value.filter((p) => p.id !== id)
  }

  return { prospectos, current, loading, fetchAll, fetchById, create, update, remove }
})
