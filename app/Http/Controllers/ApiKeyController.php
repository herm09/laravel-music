<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ApiKeyController extends Controller
{
    public function index()
    {
        $apiKeys = auth()->user()->apiKeys()->latest()->get();

        return Inertia::render('Dashboard/ApiKeys', [
            'apiKeys' => $apiKeys,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $apiKey = ApiKey::create([
            'uuid' => Str::uuid(),
            'user_id' => auth()->id(),
            'name' => $request->name,
            'key' => Str::random(40), // clé aléatoire
        ]);

        return redirect()->back()->with('success', 'Clé API créée !');
    }

    public function destroy(ApiKey $apiKey)
    {
        // Vérifie que la clé appartient bien à l'utilisateur connecté
        if ($apiKey->user_id !== auth()->id()) {
            abort(403, 'Non autorisé.');
        }

        $apiKey->delete();

        return redirect()->back()->with('success', 'Clé API supprimée.');
    }
}
