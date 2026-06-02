<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    // GET SETTINGS
    public function getSettings()
    {
        try {
            $settings = SiteSetting::limit(1)->get();
            return response()->json($settings[0] ?? []);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    // UPDATE SETTINGS (ADMIN)
    public function updateSettings(Request $request, $id = 1)
    {
        try {
            $validated = $request->validate([
                'site_name' => 'nullable|string',
                'site_title' => 'nullable|string',
                'site_description' => 'nullable|string',
                'logo_text' => 'nullable|string',
                'footer_text' => 'nullable|string',
                'tagline' => 'nullable|string',
                'footer_copy' => 'nullable|string',
                'show_hero' => 'nullable|boolean',
                'show_about' => 'nullable|boolean',
                'show_services' => 'nullable|boolean',
                'show_portfolio' => 'nullable|boolean',
                'show_contact' => 'nullable|boolean',
                'admin_name' => 'nullable|string',
                'admin_email' => 'nullable|email',
            ]);

            $settings = SiteSetting::findOrFail($id);
            $settings->update($validated);

            return response()->json(['message' => 'Settings updated successfully']);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    // GET TEST (HEALTH CHECK)
    public function test()
    {
        return response()->json(['message' => 'Backend is running!']);
    }
}