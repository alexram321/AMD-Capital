<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProspectoRequest;
use App\Http\Requests\UpdateProspectoRequest;
use App\Http\Resources\ProspectoResource;
use App\Repositories\ProspectoRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class ProspectoController extends Controller
{
    public function __construct(private readonly ProspectoRepository $repo) {}

    #[OA\Get(
        path: '/api/prospectos',
        summary: 'Listar todos los prospectos',
        description: 'Devuelve todos los prospectos ordenados del más reciente al más antiguo.',
        tags: ['Prospectos'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista de prospectos',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Prospecto')),
                    ]
                )
            ),
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        return ProspectoResource::collection($this->repo->all());
    }

    #[OA\Get(
        path: '/api/prospectos/{id}',
        summary: 'Obtener un prospecto por ID',
        tags: ['Prospectos'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID del prospecto', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Prospecto encontrado',
                content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/Prospecto')])
            ),
            new OA\Response(response: 404, description: 'No encontrado', content: new OA\JsonContent(ref: '#/components/schemas/NotFound')),
        ]
    )]
    public function show(int $id): ProspectoResource|JsonResponse
    {
        $prospecto = $this->repo->find($id);

        if (!$prospecto) {
            return response()->json(['message' => 'Prospecto no encontrado.'], 404);
        }

        return new ProspectoResource($prospecto);
    }

    #[OA\Post(
        path: '/api/prospectos',
        summary: 'Crear un nuevo prospecto',
        tags: ['Prospectos'],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ProspectoPayload')),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Prospecto creado exitosamente',
                content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/Prospecto')])
            ),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ]
    )]
    public function store(StoreProspectoRequest $request): ProspectoResource|JsonResponse
    {
        if ($this->repo->existsByNombre($request->nombre)) {
            return response()->json([
                'message' => 'Este nombre ya está registrado.',
                'errors'  => ['nombre' => ['Este nombre ya está registrado. Favor de validar.']],
            ], 422);
        }

        $prospecto = $this->repo->create($request->validated());

        return (new ProspectoResource($prospecto))->response()->setStatusCode(201);
    }

    #[OA\Put(
        path: '/api/prospectos/{id}',
        summary: 'Actualizar un prospecto existente',
        tags: ['Prospectos'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID del prospecto a actualizar', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ProspectoPayload')),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Prospecto actualizado',
                content: new OA\JsonContent(properties: [new OA\Property(property: 'data', ref: '#/components/schemas/Prospecto')])
            ),
            new OA\Response(response: 404, description: 'No encontrado',       content: new OA\JsonContent(ref: '#/components/schemas/NotFound')),
            new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ]
    )]
    public function update(UpdateProspectoRequest $request, int $id): ProspectoResource|JsonResponse
    {
        if (!$this->repo->find($id)) {
            return response()->json(['message' => 'Prospecto no encontrado.'], 404);
        }

        if ($this->repo->existsByNombre($request->nombre, excludeId: $id)) {
            return response()->json([
                'message' => 'Este nombre ya está registrado.',
                'errors'  => ['nombre' => ['Este nombre ya está registrado con otro prospecto.']],
            ], 422);
        }

        $prospecto = $this->repo->update($id, $request->validated());

        return new ProspectoResource($prospecto);
    }

    #[OA\Delete(
        path: '/api/prospectos/{id}',
        summary: 'Eliminar un prospecto',
        tags: ['Prospectos'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID del prospecto a eliminar', schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Eliminado correctamente',
                content: new OA\JsonContent(properties: [new OA\Property(property: 'message', type: 'string', example: 'Prospecto eliminado correctamente.')])
            ),
            new OA\Response(response: 404, description: 'No encontrado', content: new OA\JsonContent(ref: '#/components/schemas/NotFound')),
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        if (!$this->repo->delete($id)) {
            return response()->json(['message' => 'Prospecto no encontrado.'], 404);
        }

        return response()->json(['message' => 'Prospecto eliminado correctamente.']);
    }

    #[OA\Get(
        path: '/api/prospectos/check/nombre',
        summary: 'Verificar si un nombre ya está registrado',
        description: 'Útil para validación en tiempo real desde el formulario. Acepta `exclude_id` para ignorar el registro actual en edición.',
        tags: ['Prospectos'],
        parameters: [
            new OA\Parameter(name: 'nombre',     in: 'query', required: true,  description: 'Nombre a verificar',                                  schema: new OA\Schema(type: 'string',  example: 'María González López')),
            new OA\Parameter(name: 'exclude_id', in: 'query', required: false, description: 'ID del prospecto a excluir (para modo edición)',       schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Resultado de la verificación',
                content: new OA\JsonContent(properties: [new OA\Property(property: 'exists', type: 'boolean', example: true)])
            ),
            new OA\Response(response: 422, description: 'Parámetro nombre requerido', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ]
    )]
    public function checkNombre(Request $request): JsonResponse
    {
        $request->validate(['nombre' => 'required|string', 'exclude_id' => 'nullable|integer']);

        $exists = $this->repo->existsByNombre(
            $request->nombre,
            $request->integer('exclude_id') ?: null
        );

        return response()->json(['exists' => $exists]);
    }
}
