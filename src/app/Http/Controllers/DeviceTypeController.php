<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Contracts\Services\DeviceTypeServiceInterface;
use App\Http\Requests\StoreDeviceTypeRequest;
use App\Http\Resources\DeviceTypeResource;
use App\Models\DeviceType;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use OpenApi\Attributes\Items;
use OpenApi\Attributes\JsonContent;
use OpenApi\Attributes\Property;
use OpenApi\Attributes\Response;

class DeviceTypeController extends Controller
{
    public function __construct(
        protected DeviceTypeServiceInterface $deviceTypeService
    ) {}

	#[OA\Get(
        path: "/devices",
        summary: "Eszköztípusok listájának lekérése",
        tags: ["Devices"],
        responses: [
            new Response(
                response: 200,
                description: "Sikeres lekérdezés",
                content: new JsonContent(
                    type: "array",
                    items: new Items(
                        properties: [
                            new Property(property: "id", type: "integer", example: 1),
                            new Property(property: "brand", type: "string", example: "Dell"),
                            new Property(property: "model", type: "string", example: "Latitude 5540"),
                            new Property(property: "type_name", type: "string", example: "Dell Latitude Laptop")
                        ]
                    )
                )
            )
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        $devices = $this->deviceTypeService->getAll();
        return DeviceTypeResource::collection($devices);
    }


	#[OA\Post(
		path: '/devices',
        summary: 'Új eszköztípus létrehozása',
        requestBody: new OA\RequestBody(
            required: true,
            content: new JsonContent(
                required: ['brand', 'model', 'type_name'],
                properties: [
                    new Property(property: 'brand', type: 'string', example: 'Dell'),
                    new Property(property: 'model', type: 'string', example: 'Latitude 5540'),
                    new Property(property: 'type_name', type: 'string', example: 'Dell Latitude Laptop')
                ]
            )
        ),
        tags: ['Devices'],
        responses: [
            new Response(response: 201, description: 'Sikeresen létrehozva'),
            new Response(response: 422, description: 'Validációs hiba')
        ]
	)]
    public function store(StoreDeviceTypeRequest $request): JsonResponse
    {
        $device = $this->deviceTypeService->create($request->validated());
        return (new DeviceTypeResource($device))
            ->response()
            ->setStatusCode(201);
    }

	#[OA\Get(
        path: '/devices/{id}',
        summary: 'Egy konkrét eszköztípus részletei',
        tags: ['Devices'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new Response(response: 200, description: 'Sikeres lekérdezés'),
            new Response(response: 404, description: 'Nem található')
        ]
    )]
    public function show(DeviceType $deviceType): DeviceTypeResource
    {
        return new DeviceTypeResource($deviceType);
    }

	#[OA\Put(
        path: '/devices/{id}',
        summary: 'Eszköztípus módosítása',
        requestBody: new OA\RequestBody(
            required: true,
            content: new JsonContent(
                properties: [
                    new Property(property: 'brand', type: 'string', example: 'HP'),
                    new Property(property: 'model', type: 'string', example: 'ProBook 450'),
                    new Property(property: 'type_name', type: 'string', example: 'HP Üzleti Laptop')
                ]
            )
        ),
        tags: ['Devices'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new Response(response: 200, description: 'Sikeresen módosítva'),
            new Response(response: 422, description: 'Validációs hiba'),
            new Response(response: 404, description: 'Nem található')
        ]
    )]
    public function update(StoreDeviceTypeRequest $request, DeviceType $deviceType): DeviceTypeResource
    {
        $updatedDevice = $this->deviceTypeService->update($deviceType, $request->validated());
        return new DeviceTypeResource($updatedDevice);
    }

	#[OA\Delete(
        path: '/devices/{id}',
        summary: 'Eszköztípus törlése',
        tags: ['Devices'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new Response(response: 204, description: 'Sikeresen törölve (No Content)'),
            new Response(response: 404, description: 'Nem található')
        ]
    )]
    public function destroy(DeviceType $deviceType): JsonResponse
    {
        $this->deviceTypeService->delete($deviceType);
        return response()->json(null, 204);
    }
}
