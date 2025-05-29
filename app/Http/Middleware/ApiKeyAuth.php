<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyAuth
{
    public function handle($request, Closure $next) {
    // 1. Récupérer la clé API depuis le header
    $apiKey = $request->header('x-api-key');

    // 2. Valider la clé
    if (!$apiKey) {
        return response()->json(['error' => 'Clé API manquante'], 401);
    }

    $keyModel = \App\Models\ApiKey::where('key', $apiKey)->first();

    if (!$keyModel) {
        return response()->json(['error' => 'Clé API invalide'], 403);
    }

    // 3. Injecter l'utilisateur dans la requête
    $request->merge(['user' => $keyModel->user]);

    return $next($request);
}
}