<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Contracts\Services\ContractServiceInterface;
use App\Http\Requests\StoreContractRequest;
use App\Http\Resources\ContractListResource;
use App\Http\Resources\ContractDetailResource;
use App\Models\Contract;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class ContractController extends Controller
{
    public function __construct(
        protected ContractServiceInterface $contractService
    ) {}

    #[OA\Get(
        path: '/contracts',
        summary: 'Szerződések listájának lekérése (Eszközök nélkül)',
        tags: ['Contracts'],
        responses: [
            new OA\Response(response: 200, description: 'Sikeres lekérdezés')
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        $contracts = $this->contractService->getAll();
        return ContractListResource::collection($contracts);
    }


	#[OA\Post(
        path: '/contracts',
        summary: 'Új szerződés létrehozása',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['contract_number', 'title', 'client_name', 'signed_at'],
                properties: [
                    new OA\Property(property: 'contract_number', type: 'string', example: 'CON-2026-0001'),
                    new OA\Property(property: 'title', type: 'string', example: 'Irodai Eszköz Bérlet'),
                    new OA\Property(property: 'client_name', type: 'string', example: 'Teszt Kft.'),
                    new OA\Property(property: 'signed_at', type: 'string', format: 'date', example: '2026-06-23')
                ]
            )
        ),
        tags: ['Contracts'],
        responses: [
            new OA\Response(response: 201, description: 'Sikeresen létrehozva'),
            new OA\Response(response: 422, description: 'Validációs hiba')
        ]
    )]
    public function store(StoreContractRequest $request): JsonResponse
    {
        $contract = $this->contractService->create($request->validated());
        return (new ContractDetailResource($contract))
            ->response()
            ->setStatusCode(201);
    }


    #[OA\Get(
        path: '/contracts/{id}',
        summary: 'Egy konkrét szerződés részletei (Eszközökkel és gyári számokkal együtt!)',
        tags: ['Contracts'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Sikeres lekérdezés'),
            new OA\Response(response: 404, description: 'Nem található')
        ]
    )]
    public function show(Contract $contract): ContractDetailResource
    {
        $contract->load('deviceTypes');
        return new ContractDetailResource($contract);
    }

	#[OA\Put(
        path: '/contracts/{id}',
        summary: 'Szerződés módosítása',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'contract_number', type: 'string', example: 'CON-2026-0001-MOD'),
                    new OA\Property(property: 'title', type: 'string', example: 'Módosított Eszköz Bérlet'),
                    new OA\Property(property: 'client_name', type: 'string', example: 'Teszt Kft.'),
                    new OA\Property(property: 'signed_at', type: 'string', format: 'date', example: '2026-06-23')
                ]
            )
        ),
        tags: ['Contracts'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Sikeresen módosítva'),
            new OA\Response(response: 422, description: 'Validációs hiba'),
            new OA\Response(response: 404, description: 'Nem található')
        ]
    )]
    public function update(StoreContractRequest $request, Contract $contract): ContractDetailResource
    {
        $updatedContract = $this->contractService->update($contract, $request->validated());
        return new ContractDetailResource($updatedContract);
    }

	#[OA\Delete(
        path: '/contracts/{id}',
        summary: 'Szerződés törlése',
        tags: ['Contracts'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 204, description: 'Sikeresen törölve'),
            new OA\Response(response: 404, description: 'Nem található')
        ]
    )]
    public function destroy(Contract $contract): JsonResponse
    {
        $this->contractService->delete($contract);
        return response()->json(null, 204);
    }
}
