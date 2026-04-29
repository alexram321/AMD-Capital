import http from './http'
import type { NombreCheckResponse, Prospecto, ProspectoPayload } from '@/types'

export const prospectosApi = {
  getAll: (): Promise<Prospecto[]> =>
    http.get<{ data: Prospecto[] }>('/prospectos').then((r) => r.data.data),

  getById: (id: number): Promise<Prospecto> =>
    http.get<{ data: Prospecto }>(`/prospectos/${id}`).then((r) => r.data.data),

  create: (payload: ProspectoPayload): Promise<Prospecto> =>
    http.post<{ data: Prospecto }>('/prospectos', payload).then((r) => r.data.data),

  update: (id: number, payload: ProspectoPayload): Promise<Prospecto> =>
    http.put<{ data: Prospecto }>(`/prospectos/${id}`, payload).then((r) => r.data.data),

  delete: (id: number): Promise<void> =>
    http.delete(`/prospectos/${id}`).then(() => undefined),

  checkNombre: (nombre: string, excludeId?: number): Promise<NombreCheckResponse> =>
    http
      .get<NombreCheckResponse>('/prospectos/check/nombre', {
        params: { nombre, exclude_id: excludeId },
      })
      .then((r) => r.data),
}
