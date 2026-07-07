<?php

namespace App\Http\Controllers;

use App\Http\Resources\TypeAssuranceResource;
use App\Models\TypeAssurance;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class TypeAssuranceController extends Controller
{
    #[OA\Get(
        path: "/api/typeassurances",
        summary: "Liste de tous les types d'assurance",
        tags: ["Types d'assurance"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Liste des types d'assurance"),
            new OA\Response(response: 401, description: "Non authentifié"),
        ]
    )]
    public function index()
    {
        return TypeAssuranceResource::collection(TypeAssurance::all());
    }

    #[OA\Post(
        path: "/api/typeassurances",
        summary: "Créer un type d'assurance",
        tags: ["Types d'assurance"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(properties: [
                new OA\Property(property: "libelle", type: "string", example: "Assurance Vie"),
            ])
        ),
        responses: [
            new OA\Response(response: 200, description: "Type créé"),
            new OA\Response(response: 401, description: "Non authentifié"),
        ]
    )]
    public function store(Request $request)
    {
        $typeAssurance = new TypeAssurance();
        $typeAssurance->libelle = $request->libelle;
        $typeAssurance->save();
        return new TypeAssuranceResource($typeAssurance);
    }

    #[OA\Get(
        path: "/api/typeassurances/{id}",
        summary: "Afficher un type d'assurance",
        tags: ["Types d'assurance"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Détail du type d'assurance"),
            new OA\Response(response: 404, description: "Non trouvé"),
        ]
    )]
    public function show(TypeAssurance $typeAssurance)
    {
        return new TypeAssuranceResource($typeAssurance);
    }

    #[OA\Put(
        path: "/api/typeassurances/{id}",
        summary: "Modifier un type d'assurance",
        tags: ["Types d'assurance"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer")),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(properties: [
                new OA\Property(property: "libelle", type: "string", example: "Assurance Santé"),
            ])
        ),
        responses: [
            new OA\Response(response: 200, description: "Type modifié"),
            new OA\Response(response: 404, description: "Non trouvé"),
        ]
    )]
    public function update(Request $request, TypeAssurance $typeAssurance)
    {
        $typeAssurance->libelle = $request->libelle;
        $typeAssurance->save();
        return new TypeAssuranceResource($typeAssurance);
    }

    #[OA\Delete(
        path: "/api/typeassurances/{id}",
        summary: "Supprimer un type d'assurance",
        tags: ["Types d'assurance"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Type supprimé"),
            new OA\Response(response: 404, description: "Non trouvé"),
        ]
    )]
    public function destroy(TypeAssurance $typeAssurance)
    {
        $typeAssurance->delete();
        return response()->json(['message' => 'Supprimé avec succès']);
    }
}
