<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ApiKeyController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('ApiKeys/Index', [
            'apiKeys' => $request->user()->apiKeys()->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate(['name' => ['required', 'string', 'max:255']]);

        $plain = 'sk_' . Str::random(40);

        $request->user()->apiKeys()->create([
            'uuid' => 'key-' . Str::uuid(),
            'name' => $request->name,
            'key' => hash('sha256', $plain),
        ]);

        return redirect()->route('api-keys.index')->with('newKey', $plain);
    }

    public function update(Request $request, ApiKey $apiKey)
    {
        abort_unless($apiKey->user_id === $request->user()->id, 403);

        $request->validate(['name' => ['required', 'string', 'max:255']]);

        $apiKey->update(['name' => $request->name]);

        return redirect()->route('api-keys.index');
    }

    public function destroy(Request $request, ApiKey $apiKey)
    {
        abort_unless($apiKey->user_id === $request->user()->id, 403);

        $apiKey->delete();

        return redirect()->route('api-keys.index');
    }
}