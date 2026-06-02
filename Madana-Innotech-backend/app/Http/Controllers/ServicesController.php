<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServicesController extends Controller
{
    public function getServices()
    {
        try {
            $services = Service::all();
            return response()->json($services);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    public function addService(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string',
                'description' => 'required|string',
            ]);

            Service::create($validated);
            return response()->json(['message' => 'Service added']);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    public function updateService(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string',
                'description' => 'required|string',
            ]);

            $service = Service::findOrFail($id);
            $service->update($validated);

            return response()->json(['message' => 'Service updated']);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    public function deleteService($id)
    {
        try {
            Service::findOrFail($id)->delete();
            return response()->json(['message' => 'Service deleted']);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }
}