<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $plain = $request->header('x-api-key');

        $apiKey = $plain
            ? ApiKey::with('user')->where('key', hash('sha256', $plain))->first()
            : null;

        if (! $apiKey) {
            return response()->json(['message' => 'Clé API invalide ou manquante'], 401);
        }

        $request->setUserResolver(fn () => $apiKey->user);

        return $next($request);
    }
}