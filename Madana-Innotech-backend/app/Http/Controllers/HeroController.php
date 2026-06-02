<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    // GET HERO
    public function getHero()
    {
        try {
            $hero = Hero::all();
            return response()->json($hero);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    // UPDATE HERO (ADMIN)
    public function updateHero(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'title' => 'nullable|string',
                'description' => 'nullable|string',
                'tagline' => 'nullable|string',
                'years_experience' => 'nullable|string',
                'projects_done' => 'nullable|string',
                'client_satisfaction' => 'nullable|string',
            ]);

            $hero = Hero::findOrFail($id);
            $hero->update($validated);

            return response()->json([
                'message' => 'Hero updated successfully',
                'data' => $hero
            ]);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }
}