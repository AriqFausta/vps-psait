<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\AboutSkill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    // GET ABOUT
    public function getAbout()
    {
        try {
            $about = About::all();
            return response()->json($about);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    // UPDATE ABOUT (ADMIN)
    public function updateAbout(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'title' => 'nullable|string',
                'description1' => 'nullable|string',
                'description2' => 'nullable|string',
                'years_excellence' => 'nullable|string',
                'badge_label' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // max 5MB
            ]);

            $about = About::findOrFail($id);

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($about->image && Storage::disk('public')->exists($about->image)) {
                    Storage::disk('public')->delete($about->image);
                }

                // Store new image
                $imagePath = $request->file('image')->store('about', 'public');
                $validated['image'] = $imagePath;
            }

            $about->update($validated);

            return response()->json(['message' => 'About updated successfully', 'image' => $about->image]);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    // GET ABOUT SKILLS
    public function getSkills()
    {
        try {
            $skills = AboutSkill::all();
            return response()->json($skills);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    // ADD SKILL
    public function addSkill(Request $request)
    {
        try {
            $validated = $request->validate([
                'skill_name' => 'required|string',
            ]);

            $skill = AboutSkill::create([
                'name' => $validated['skill_name']
            ]);

            return response()->json([
                'id' => $skill->id,
                'name' => $skill->name,
                'message' => 'Skill added'
            ]);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    // DELETE SKILL (ADMIN)
    public function deleteSkill($id)
    {
        try {
            AboutSkill::findOrFail($id)->delete();
            return response()->json(['message' => 'Skill deleted']);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    // UPDATE SKILL (ADMIN)
    public function updateSkill(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'skill_name' => 'required|string',
            ]);

            $skill = AboutSkill::findOrFail($id);
            $skill->update(['name' => $validated['skill_name']]);

            return response()->json(['message' => 'Skill updated successfully']);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }
}