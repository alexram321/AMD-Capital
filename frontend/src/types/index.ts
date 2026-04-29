export interface Estado {
  id: number
  c_estado: string
  descripcion: string
}

export interface Ciudad {
  id: number
  c_estado: string
  descripcion: string
}

export interface Plazo {
  id: number
  descripcion: string
}

export interface Equipo {
  id: number
  descripcion: string
}

export interface Prospecto {
  id: number
  folio: string
  nombre: string
  telefono: string
  direccion: string
  ciudad_id: number
  estado_id: number
  referencia: string
  email: string
  equipo_id: number | null
  plazo_id: number
  apertura: string
  enganche: string
  total_equipo: string
  registro: string
}

export type ProspectoPayload = Omit<Prospecto, 'id' | 'folio' | 'registro'>

export interface ApiValidationError {
  message: string
  errors: Record<string, string[]>
}

export interface NombreCheckResponse {
  exists: boolean
}
