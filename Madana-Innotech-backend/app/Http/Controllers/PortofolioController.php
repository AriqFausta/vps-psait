<?php

namespace App\Http\Controllers;

use App\Models\Portofolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortofolioController extends Controller
{
    // GET PORTFOLIO
    public function getPortofolio()
    {
        try {
            $portfolio = Portofolio::all();
            return response()->json($portfolio);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    // GET PORTFOLIO BY ID
    public function getPortfolioById($id)
    {
        try {
            $portfolio = Portofolio::findOrFail($id);
            return response()->json($portfolio);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 404);
        }
    }

    // ADD PORTFOLIO (ADMIN)
    public function addPortofolio(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string',
                'description' => 'required|string',
                'category' => 'required|string',
                'conversion_improvement' => 'nullable|string',
                'checkout_time_reduction' => 'nullable|string',
                'project_duration_metric' => 'nullable|string',
                'client_name' => 'nullable|string',
                'year' => 'nullable|string',
                'scope' => 'nullable|string',
                'industry' => 'nullable|string',
                'duration' => 'nullable|string',
                'overview' => 'nullable|string',
                'deliverables' => 'nullable|string', // Allow as string since frontend sends JSON
                'hero_image' => 'nullable|string',
                'portfolio_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            ]);

            // Parse deliverables if it's a JSON string
            if (!empty($validated['deliverables']) && is_string($validated['deliverables'])) {
                $decoded = json_decode($validated['deliverables'], true);
                $validated['deliverables'] = is_array($decoded) ? $decoded : [];
            } else {
                $validated['deliverables'] = [];
            }

            // Handle image upload
            if ($request->hasFile('portfolio_image')) {
                \Log::info('Processing portfolio image upload for create');
                $imagePath = $request->file('portfolio_image')->store('portfolio', 'public');
                $validated['portfolio_image'] = $imagePath;
                \Log::info('Portfolio image stored', ['path' => $imagePath]);
            }

            $portfolio = Portofolio::create($validated);
            return response()->json([
                'message' => 'Portfolio added',
                'data' => $portfolio,
                'portfolio_image' => $portfolio->portfolio_image
            ]);
        } catch (\Exception $error) {
            \Log::error('Portfolio create error', [
                'error' => $error->getMessage(),
                'trace' => $error->getTraceAsString()
            ]);
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    // UPDATE PORTFOLIO (ADMIN)
    public function updatePortofolio(Request $request, $id)
    {
        try {
            \Log::info('Update portfolio request received', [
                'id' => $id,
                'has_file' => $request->hasFile('portfolio_image'),
                'request_keys' => array_keys($request->all()),
            ]);

            $validated = $request->validate([
                'title' => 'required|string',
                'description' => 'required|string',
                'category' => 'required|string',
                'conversion_improvement' => 'nullable|string',
                'checkout_time_reduction' => 'nullable|string',
                'project_duration_metric' => 'nullable|string',
                'client_name' => 'nullable|string',
                'year' => 'nullable|string',
                'scope' => 'nullable|string',
                'industry' => 'nullable|string',
                'duration' => 'nullable|string',
                'overview' => 'nullable|string',
                'deliverables' => 'nullable|string', // Allow string for JSON
                'hero_image' => 'nullable|string',
                'portfolio_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            ]);

            \Log::info('Validation passed');

            // Parse deliverables if it's a JSON string
            if (!empty($validated['deliverables']) && is_string($validated['deliverables'])) {
                \Log::info('Parsing deliverables JSON', ['raw' => substr($validated['deliverables'], 0, 50)]);
                $decoded = json_decode($validated['deliverables'], true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    \Log::warning('JSON decode error', ['error' => json_last_error_msg()]);
                }
                $validated['deliverables'] = is_array($decoded) ? $decoded : [];
                \Log::info('Deliverables parsed', ['count' => count($validated['deliverables'])]);
            } else {
                $validated['deliverables'] = [];
            }

            $portfolio = Portofolio::findOrFail($id);

            // Handle image upload
            if ($request->hasFile('portfolio_image')) {
                \Log::info('Processing portfolio image upload for update');
                
                // Delete old image if exists
                if ($portfolio->portfolio_image && Storage::disk('public')->exists($portfolio->portfolio_image)) {
                    Storage::disk('public')->delete($portfolio->portfolio_image);
                    \Log::info('Old image deleted', ['path' => $portfolio->portfolio_image]);
                }

                // Store new image
                $imagePath = $request->file('portfolio_image')->store('portfolio', 'public');
                $validated['portfolio_image'] = $imagePath;
                \Log::info('New portfolio image stored', ['path' => $imagePath]);
            }

            $portfolio->update($validated);
            
            \Log::info('Portfolio updated successfully', [
                'id' => $id,
                'has_image' => !empty($portfolio->portfolio_image)
            ]);

            return response()->json([
                'message' => 'Portfolio updated',
                'data' => $portfolio
            ]);
        } catch (\Exception $error) {
            \Log::error('Portfolio update error', [
                'id' => $id,
                'error' => $error->getMessage(),
                'trace' => $error->getTraceAsString()
            ]);
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    // DELETE PORTFOLIO (ADMIN)
    public function deletePortofolio($id)
    {
        try {
            $portfolio = Portofolio::findOrFail($id);
            
            // Delete portfolio image if exists
            if ($portfolio->portfolio_image && Storage::disk('public')->exists($portfolio->portfolio_image)) {
                Storage::disk('public')->delete($portfolio->portfolio_image);
            }
            
            $portfolio->delete();
            return response()->json(['message' => 'Portfolio deleted']);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }
}
