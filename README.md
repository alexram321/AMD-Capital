# PayJoy — Sistema de Gestión de Prospectos

Aplicación web para el registro y seguimiento de prospectos de financiamiento de equipos móviles. Construida con una arquitectura desacoplada: API REST en Laravel y SPA en Vue 3.

---

## Estructura del proyecto

```
PHP/
├── backend/          # API REST Laravel
└── frontend/         # SPA Vue 3
```

---

## Requisitos previos

- PHP 8.3+
- Composer
- Node.js 18+
- npm

### Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

### Frontend

```bash
cd frontend
npm install
```

---

## Variables de entorno

### `backend/.env`

```env
APP_NAME=PayJoy
APP_ENV=local
APP_KEY=              # generada con php artisan key:generate
APP_DEBUG=true
APP_URL=http://localhost:8000

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=debug

DB_CONNECTION=sqlite  # usado internamente por Sanctum

L5_SWAGGER_GENERATE_ALWAYS=true
```

### `frontend/.env`

```env
VITE_API_URL=http://localhost:8000/api
```

---

## Ejecución en desarrollo

Abrir dos terminales:

```bash
# Terminal 1 — Backend (puerto 8000)
cd backend
php artisan serve

# Terminal 2 — Frontend (puerto 5173)
cd frontend
npm run dev
```

La aplicación queda disponible en **http://localhost:5173**

---

## Arquitectura del backend

### Almacenamiento

No utiliza base de datos relacional. Los datos se persisten en archivos JSON dentro de `backend/database/json/`:

| Archivo | Descripción |
|---------|-------------|
| `prospectos.json` | Registros principales |
| `estados.json` | Catálogo de estados |
| `ciudades.json` | Catálogo de ciudades (filtradas por estado) |
| `plazos.json` | Plazos de financiamiento disponibles |
| `equipos.json` | Catálogo de equipos financiables |

### Capas

```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── ProspectoController.php   # CRUD + validación de duplicados
│   │   └── CatalogController.php     # Catálogos de referencia
│   ├── Requests/
│   │   ├── StoreProspectoRequest.php
│   │   └── UpdateProspectoRequest.php
│   └── Resources/
│       └── ProspectoResource.php
├── Repositories/
│   ├── JsonRepository.php            # Base: read / write / nextId
│   ├── ProspectoRepository.php
│   └── CatalogRepository.php
└── OpenApi/
    └── ApiInfo.php                   # Schemas y metadata Swagger
```

### Endpoints

| Método | Ruta | Descripción |
|--------|------|-------------|
| `GET` | `/api/prospectos` | Listar prospectos |
| `POST` | `/api/prospectos` | Crear prospecto |
| `GET` | `/api/prospectos/{id}` | Obtener prospecto |
| `PUT` | `/api/prospectos/{id}` | Actualizar prospecto |
| `DELETE` | `/api/prospectos/{id}` | Eliminar prospecto |
| `GET` | `/api/prospectos/check/nombre` | Verificar nombre duplicado |
| `GET` | `/api/catalogos/estados` | Listar estados |
| `GET` | `/api/catalogos/ciudades?estado=CHI` | Ciudades por estado |
| `GET` | `/api/catalogos/plazos` | Listar plazos |
| `GET` | `/api/catalogos/equipos` | Listar equipos |

### Documentación Swagger

Disponible en **http://localhost:8000/api-docs** una vez levantado el servidor.

Se regenera automáticamente en cada request (`L5_SWAGGER_GENERATE_ALWAYS=true`).

---

## Arquitectura del frontend

### Estructura

```
src/
├── api/
│   ├── http.ts          # Instancia Axios configurada
│   ├── prospectos.ts    # Llamadas al API de prospectos
│   └── catalogs.ts      # Llamadas a catálogos
├── stores/
│   ├── prospectos.ts    # Estado global de prospectos (Pinia)
│   └── catalogs.ts      # Estado de catálogos con caché en memoria
├── views/
│   ├── ProspectosView.vue    # Lista con stats y buscador
│   └── ProspectoFormView.vue # Formulario crear / editar / ver
├── components/
│   ├── ProspectoTable.vue
│   └── ui/
│       ├── AppAlert.vue
│       ├── AppIcon.vue   # Íconos SVG (Heroicons)
│       └── AppSpinner.vue
├── router/index.ts
└── types/index.ts        # Interfaces TypeScript
```

### Rutas

| Ruta | Vista | Descripción |
|------|-------|-------------|
| `/prospectos` | `ProspectosView` | Lista de prospectos |
| `/prospectos/nuevo` | `ProspectoFormView` | Crear prospecto |
| `/prospectos/:id` | `ProspectoFormView` | Ver detalle (solo lectura) |
| `/prospectos/:id/editar` | `ProspectoFormView` | Editar prospecto |

---

## Validaciones implementadas

- Nombre obligatorio, mínimo 5 caracteres, sin duplicados (verificación en tiempo real contra la API)
- Teléfono y teléfono de referencia: exactamente 10 dígitos
- Correo electrónico con formato válido
- Enganche y total equipo: valores numéricos obligatorios
- Fecha de apertura obligatoria en formato `YYYY-MM-DD`
- Plazo, estado y ciudad obligatorios
- Ciudades se cargan dinámicamente al seleccionar un estado

La validación corre en dos capas: cliente (inmediata) y servidor (Form Requests de Laravel con mensajes en español).
