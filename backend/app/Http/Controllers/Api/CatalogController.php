<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\CatalogRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class CatalogController extends Controller
{
    public function __construct(private readonly CatalogRepository $repo) {}

    #[OA\Get(
        path: '/api/catalogos/estados',
        summary: 'Listar todos los estados',
        description: 'Devuelve los 32 estados de la República Mexicana ordenados alfabéticamente.',
        tags: ['Catálogos'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista de estados',
                content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Estado'))
            ),
        ]
    )]
    public function estados(): JsonResponse
    {
        return response()->json($this->repo->forFile('estados'));
    }

    #[OA\Get(
        path: '/api/catalogos/ciudades',
        summary: 'Listar ciudades por estado',
        description: 'Devuelve las ciudades que pertenecen al estado indicado mediante su clave (c_estado).',
        tags: ['Catálogos'],
        parameters: [
            new OA\Parameter(
                name: 'estado',
                in: 'query',
                required: true,
                description: 'Clave del estado (campo c_estado). Ejemplos: CHI, NL, JAL, CDMX',
                schema: new OA\Schema(type: 'string', example: 'CHI')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista de ciudades del estado',
                content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Ciudad'))
            ),
            new OA\Response(response: 422, description: 'Parámetro estado requerido', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ]
    )]
    public function ciudades(Request $request): JsonResponse
    {
        $request->validate(['estado' => 'required|string']);

        return response()->json($this->repo->ciudadesByEstado($request->estado));
    }

    #[OA\Get(
        path: '/api/catalogos/plazos',
        summary: 'Listar plazos de financiamiento',
        description: 'Devuelve los plazos disponibles: 3, 6, 9, 12, 18 y 24 meses.',
        tags: ['Catálogos'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista de plazos',
                content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Plazo'))
            ),
        ]
    )]
    public function plazos(): JsonResponse
    {
        return response()->json($this->repo->forFile('plazos'));
    }

    #[OA\Get(
        path: '/api/catalogos/equipos',
        summary: 'Listar equipos disponibles',
        description: 'Devuelve el catálogo de equipos que se pueden financiar.',
        tags: ['Catálogos'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Lista de equipos',
                content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Equipo'))
            ),
        ]
    )]
    public function equipos(): JsonResponse
    {
        return response()->json($this->repo->forFile('equipos'));
    }
}
