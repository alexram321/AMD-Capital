import { defineStore } from 'pinia'
import { ref } from 'vue'
import { catalogsApi } from '@/api/catalogs'
import type { Ciudad, Equipo, Estado, Plazo } from '@/types'

export const useCatalogsStore = defineStore('catalogs', () => {
  const estados = ref<Estado[]>([])
  const ciudades = ref<Ciudad[]>([])
  const plazos = ref<Plazo[]>([])
  const equipos = ref<Equipo[]>([])

  async function loadEstados() {
    if (estados.value.length) return
    estados.value = await catalogsApi.getEstados()
  }

  async function loadCiudades(cEstado: string) {
    ciudades.value = await catalogsApi.getCiudades(cEstado)
  }

  async function loadPlazos() {
    if (plazos.value.length) return
    plazos.value = await catalogsApi.getPlazos()
  }

  async function loadEquipos() {
    if (equipos.value.length) return
    equipos.value = await catalogsApi.getEquipos()
  }

  function estadoByCEstado(cEstado: string): Estado | undefined {
    return estados.value.find((e) => e.c_estado === cEstado)
  }

  function estadoById(id: number): Estado | undefined {
    return estados.value.find((e) => e.id === id)
  }

  return {
    estados,
    ciudades,
    plazos,
    equipos,
    loadEstados,
    loadCiudades,
    loadPlazos,
    loadEquipos,
    estadoByCEstado,
    estadoById,
  }
})
