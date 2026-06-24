<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\AttachDeviceToContractRequest;
use App\Models\Contract;
use App\Http\Resources\ContractDetailResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use OpenApi\Attributes as OA;

class ContractDeviceController extends Controller
{

	#[OA\Post(
        path: '/contracts/{contract}/devices',
        summary: 'Konkrét eszköz hozzáadása egy szerződéshez egyedi gyári számmal',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['device_type_id', 'serial_number'],
                properties: [
                    new OA\Property(property: 'device_type_id', type: 'integer', example: 1),
                    new OA\Property(property: 'serial_number', type: 'string', example: 'DELL-SN-2026-XYZ')
                ]
            )
        ),
        tags: ['Contract Relations'],
        parameters: [
            new OA\Parameter(name: 'contract', description: 'A szerződés ID-ja', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Sikeres hozzáadás, visszaadja a frissített szerződést'),
            new OA\Response(response: 422, description: 'Validációs hiba (pl. már létező gyári szám)')
        ]
    )]
    public function attach(AttachDeviceToContractRequest $request, Contract $contract): ContractDetailResource
    {
        $contract->deviceTypes()->attach(
            $request->input('device_type_id'),
            ['serial_number' => $request->input('serial_number')]
        );

        $contract->load('deviceTypes');
        return new ContractDetailResource($contract);
    }


	#[OA\Delete(
        path: '/contracts/{contract}/devices',
        summary: 'Eszköz levétele a szerződésről gyári szám alapján',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['serial_number'],
                properties: [
                    new OA\Property(property: 'serial_number', type: 'string', example: 'DELL-SN-2026-XYZ')
                ]
            )
        ),
        tags: ['Contract Relations'],
        parameters: [
            new OA\Parameter(name: 'contract', description: 'A szerződés ID-ja', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Sikeres eltávolítás'),
            new OA\Response(response: 422, description: 'Validációs hiba (nem létező gyári szám)')
        ]
    )]
    public function detach(Request $request, Contract $contract): JsonResponse
    {
        $request->validate([
            'serial_number' => ['required', 'string', 'exists:contract_device,serial_number']
        ]);

        $serialNumber = $request->input('serial_number');

        $detached = $contract->deviceTypes()
            ->newPivotStatementForId($contract->id)
            ->where('serial_number', $serialNumber)
            ->delete();

        if (!$detached) {
            throw ValidationException::withMessages([
                'serial_number' => ['Ez a gyári szám nem tartozik ehhez a szerződéshez.']
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Eszköz sikeresen levéve a szerződésről.'
        ], 200);
    }
}
