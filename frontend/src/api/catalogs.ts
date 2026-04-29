import http from './http'
import type { Ciudad, Equipo, Estado, Plazo } from '@/types'

export const catalogsApi = {
  getEstados: (): Promise<Estado[]> =>
    http.get<Estado[]>('/catalogos/estados').then((r) => r.data),

  getCiudades: (cEstado: string): Promise<Ciudad[]> =>
    http.get<Ciudad[]>('/catalogos/ciudades', { params: { estado: cEstado } }).then((r) => r.data),

  getPlazos: (): Promise<Plazo[]> =>
    http.get<Plazo[]>('/catalogos/plazos').then((r) => r.data),

  getEquipos: (): Promise<Equipo[]> =>
    http.get<Equipo[]>('/catalogos/equipos').then((r) => r.data),
}
