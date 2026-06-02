<?php

namespace App\Http\Controllers;

use App\Models\Technology;
use App\Models\TechnologyCategory;
use Illuminate\Http\Request;

class TechnologyController extends Controller
{
    /**
     * Health check endpoint
     */
    public function healthCheck()
    {
        return response()->json(['status' => 'ok', 'message' => 'Technology controller is working']);
    }

    /**
     * Get all technologies grouped by category
     */
    public function getAllTechnologies()
    {
        try {
            $categories = TechnologyCategory::with('technologies')
                ->orderBy('order')
                ->get();
            
            return response()->json($categories);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    /**
     * Get all technology categories
     */
    public function getCategories()
    {
        try {
            $categories = TechnologyCategory::orderBy('order')->get();
            return response()->json($categories);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    /**
     * Get technologies by category
     */
    public function getTechnologiesByCategory($categoryId)
    {
        try {
            $technologies = Technology::where('technology_category_id', $categoryId)
                ->orderBy('order')
                ->get();
            
            return response()->json($technologies);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    /**
     * Add new technology category
     */
    public function addCategory(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|unique:technology_categories',
                'description' => 'nullable|string',
                'order' => 'nullable|integer',
            ]);

            TechnologyCategory::create($validated);
            return response()->json(['message' => 'Category added']);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    /**
     * Update technology category
     */
    public function updateCategory(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|unique:technology_categories,name,' . $id,
                'description' => 'nullable|string',
                'order' => 'nullable|integer',
            ]);

            $category = TechnologyCategory::findOrFail($id);
            $category->update($validated);

            return response()->json(['message' => 'Category updated']);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    /**
     * Delete technology category
     */
    public function deleteCategory($id)
    {
        try {
            TechnologyCategory::findOrFail($id)->delete();
            return response()->json(['message' => 'Category deleted']);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    /**
     * Add new technology
     */
    public function addTechnology(Request $request)
    {
        try {
            $validated = $request->validate([
                'technology_category_id' => 'required|exists:technology_categories,id',
                'name' => 'required|string',
                'icon' => 'nullable|string',
                'order' => 'nullable|integer',
            ]);

            Technology::create($validated);
            return response()->json(['message' => 'Technology added']);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    /**
     * Update technology
     */
    public function updateTechnology(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'technology_category_id' => 'required|exists:technology_categories,id',
                'name' => 'required|string',
                'icon' => 'nullable|string',
                'order' => 'nullable|integer',
            ]);

            $technology = Technology::findOrFail($id);
            $technology->update($validated);

            return response()->json(['message' => 'Technology updated']);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    /**
     * Delete technology
     */
    public function deleteTechnology($id)
    {
        try {
            Technology::findOrFail($id)->delete();
            return response()->json(['message' => 'Technology deleted']);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }
}
