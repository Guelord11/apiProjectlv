<?php

namespace App\Http\Controllers;

use App\Http\Resources\AssuranceResource;
use App\Models\Assurance;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class AssuranceController extends Controller
{
    #[OA\Get(
        path: "/api/assurances",
        summary: "Liste de toutes les assurances",
        tags: ["Assurances"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Liste des assurances"),
            new OA\Response(response: 401, description: "Non authentifié"),
        ]
    )]
    public function index()
    {
        return AssuranceResource::collection(Assurance::all());
    }

    #[OA\Post(
        path: "/api/assurances",
        summary: "Créer une assurance",
        tags: ["Assurances"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(properties: [
                new OA\Property(property: "libelle", type: "string", example: "Assurance Auto"),
                new OA\Property(property: "montant", type: "number", example: 150000),
                new OA\Property(property: "bonus", type: "number", example: 10000),
            ])
        ),
        responses: [
            new OA\Response(response: 200, description: "Assurance créée"),
            new OA\Response(response: 401, description: "Non authentifié"),
        ]
    )]
    public function store(Request $request)
    {
        $assurance = new Assurance();
        $assurance->libelle = $request->libelle;
        $assurance->montant = $request->montant;
        $assurance->bonus   = $request->bonus;
        $assurance->save();
        return new AssuranceResource($assurance);
    }

    #[OA\Get(
        path: "/api/assurances/{id}",
        summary: "Afficher une assurance",
        tags: ["Assurances"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Détail de l'assurance"),
            new OA\Response(response: 404, description: "Non trouvé"),
        ]
    )]
    public function show(Assurance $assurance)
    {
        return new AssuranceResource($assurance);
    }

    #[OA\Put(
        path: "/api/assurances/{id}",
        summary: "Modifier une assurance",
        tags: ["Assurances"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer")),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(properties: [
                new OA\Property(property: "libelle", type: "string", example: "Assurance Vie"),
                new OA\Property(property: "montant", type: "number", example: 200000),
                new OA\Property(property: "bonus", type: "number", example: 15000),
            ])
        ),
        responses: [
            new OA\Response(response: 200, description: "Assurance modifiée"),
            new OA\Response(response: 404, description: "Non trouvé"),
        ]
    )]
    public function update(Request $request, Assurance $assurance)
    {
        $assurance->libelle = $request->libelle;
        $assurance->montant = $request->montant;
        $assurance->bonus   = $request->bonus;
        $assurance->save();
        return new AssuranceResource($assurance);
    }

    #[OA\Delete(
        path: "/api/assurances/{id}",
        summary: "Supprimer une assurance",
        tags: ["Assurances"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Assurance supprimée"),
            new OA\Response(response: 404, description: "Non trouvé"),
        ]
    )]
    public function destroy(Assurance $assurance)
    {
        $assurance->delete();
        return response()->json(['message' => 'Supprimé avec succès']);
    }
}
