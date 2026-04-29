<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Prospectos API',
    description: 'Documentacion de APIs',
    contact: new OA\Contact(name: 'Equipo de Desarrollo'),
)]
#[OA\Server(url: 'http://localhost:8000')]
#[OA\Tag(name: 'Prospectos')]
#[OA\Tag(name: 'Catálogos')]

#[OA\Schema(
    schema: 'Prospecto',
    properties: [
        new OA\Property(property: 'id',           type: 'integer', example: 1),
        new OA\Property(property: 'folio',        type: 'string',  example: '00001'),
        new OA\Property(property: 'nombre',       type: 'string',  example: 'María González López'),
        new OA\Property(property: 'telefono',     type: 'string',  example: '6561234567'),
        new OA\Property(property: 'direccion',    type: 'string',  example: 'Av. Tecnológico 1234, Col. Centro'),
        new OA\Property(property: 'ciudad_id',    type: 'integer', example: 1),
        new OA\Property(property: 'estado_id',    type: 'integer', example: 6),
        new OA\Property(property: 'referencia',   type: 'string',  example: '6569876543'),
        new OA\Property(property: 'email',        type: 'string',  format: 'email', example: 'maria@email.com'),
        new OA\Property(property: 'equipo_id',    type: 'integer', nullable: true, example: 1),
        new OA\Property(property: 'plazo_id',     type: 'integer', example: 4),
        new OA\Property(property: 'apertura',     type: 'string',  format: 'date', example: '2024-01-15'),
        new OA\Property(property: 'enganche',     type: 'string',  example: '500.00'),
        new OA\Property(property: 'total_equipo', type: 'string',  example: '4999.00'),
        new OA\Property(property: 'registro',     type: 'string',  format: 'date-time', example: '2024-01-15 10:30:00'),
    ]
)]
#[OA\Schema(
    schema: 'ProspectoPayload',
    required: ['nombre', 'telefono', 'ciudad_id', 'estado_id', 'plazo_id', 'apertura', 'enganche', 'total_equipo'],
    properties: [
        new OA\Property(property: 'nombre',       type: 'string',  minLength: 5, maxLength: 100, example: 'María González López'),
        new OA\Property(property: 'telefono',     type: 'string',  example: '6561234567', description: 'Exactamente 10 dígitos'),
        new OA\Property(property: 'direccion',    type: 'string',  maxLength: 100, example: 'Av. Tecnológico 1234'),
        new OA\Property(property: 'ciudad_id',    type: 'integer', example: 1),
        new OA\Property(property: 'estado_id',    type: 'integer', example: 6),
        new OA\Property(property: 'referencia',   type: 'string',  example: '6569876543', description: '10 dígitos, opcional'),
        new OA\Property(property: 'email',        type: 'string',  format: 'email', example: 'maria@email.com'),
        new OA\Property(property: 'equipo_id',    type: 'integer', nullable: true, example: 1),
        new OA\Property(property: 'plazo_id',     type: 'integer', example: 4),
        new OA\Property(property: 'apertura',     type: 'string',  format: 'date', example: '2024-01-15'),
        new OA\Property(property: 'enganche',     type: 'number',  example: 500.00),
        new OA\Property(property: 'total_equipo', type: 'number',  example: 4999.00),
    ]
)]
#[OA\Schema(
    schema: 'ValidationError',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'El nombre es obligatorio.'),
        new OA\Property(
            property: 'errors',
            type: 'object',
            example: ['nombre' => ['El nombre debe tener al menos 5 caracteres.']]
        ),
    ]
)]
#[OA\Schema(
    schema: 'NotFound',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Prospecto no encontrado.'),
    ]
)]
#[OA\Schema(
    schema: 'Estado',
    properties: [
        new OA\Property(property: 'id',          type: 'integer', example: 6),
        new OA\Property(property: 'c_estado',    type: 'string',  example: 'CHI'),
        new OA\Property(property: 'descripcion', type: 'string',  example: 'Chihuahua'),
    ]
)]
#[OA\Schema(
    schema: 'Ciudad',
    properties: [
        new OA\Property(property: 'id',          type: 'integer', example: 1),
        new OA\Property(property: 'c_estado',    type: 'string',  example: 'CHI'),
        new OA\Property(property: 'descripcion', type: 'string',  example: 'Ciudad Juárez'),
    ]
)]
#[OA\Schema(
    schema: 'Plazo',
    properties: [
        new OA\Property(property: 'id',          type: 'integer', example: 4),
        new OA\Property(property: 'descripcion', type: 'string',  example: '12 meses'),
    ]
)]
#[OA\Schema(
    schema: 'Equipo',
    properties: [
        new OA\Property(property: 'id',          type: 'integer', example: 1),
        new OA\Property(property: 'descripcion', type: 'string',  example: 'Samsung Galaxy A15'),
    ]
)]
class ApiInfo {}
