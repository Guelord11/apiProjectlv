<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use OpenApi\Attributes as OA;

#[OA\Info(title: "API Assurance", version: "1.0.0", description: "Documentation de l'API de gestion des assurances")]
#[OA\Server(url: "http://127.0.0.1:8000", description: "Serveur local")]
#[OA\SecurityScheme(securityScheme: "bearerAuth", type: "http", scheme: "bearer", bearerFormat: "JWT")]
class AuthController extends Controller
{
    #[OA\Post(
        path: "/api/register",
        summary: "Créer un compte",
        tags: ["Authentification"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(properties: [
                new OA\Property(property: "name", type: "string", example: "John Doe"),
                new OA\Property(property: "email", type: "string", example: "john@example.com"),
                new OA\Property(property: "password", type: "string", example: "password123"),
            ])
        ),
        responses: [
            new OA\Response(response: 201, description: "Compte créé avec succès",
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: "token", type: "string"),
                ])
            ),
        ]
    )]
    public function register(Request $request)
    {
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);
        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json(['token' => $token], 201);
    }

    #[OA\Post(
        path: "/api/login",
        summary: "Se connecter",
        tags: ["Authentification"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(properties: [
                new OA\Property(property: "email", type: "string", example: "john@example.com"),
                new OA\Property(property: "password", type: "string", example: "password123"),
            ])
        ),
        responses: [
            new OA\Response(response: 200, description: "Connexion réussie",
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: "token", type: "string"),
                ])
            ),
            new OA\Response(response: 401, description: "Identifiants invalides"),
        ]
    )]
    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Identifiants invalides'], 401);
        }
        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json(['token' => $token]);
    }

    #[OA\Post(
        path: "/api/logout",
        summary: "Se déconnecter",
        tags: ["Authentification"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Déconnecté avec succès"),
        ]
    )]
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Déconnecté avec succès']);
    }
}
