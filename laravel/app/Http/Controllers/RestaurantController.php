<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RestaurantController extends Controller
{
    // GET - отримати всі ресторани
    public function index(): JsonResponse
    {
        return response()->json(Restaurant::all());
    }

    // GET - отримати один ресторан
    public function show(int $id): JsonResponse
    {
        $restaurant = Restaurant::find($id);
        if (!$restaurant) {
            return response()->json(['error' => 'Not found'], 404);
        }
        return response()->json($restaurant);
    }

    // POST - створити ресторан
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
        ]);

        $restaurant = Restaurant::create($validated);
        return response()->json($restaurant, 201);
    }

    // PATCH - оновити ресторан
    public function update(Request $request, int $id): JsonResponse
    {
        $restaurant = Restaurant::find($id);
        if (!$restaurant) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'address' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20',
            'email' => 'sometimes|email|max:255',
        ]);

        $restaurant->update($validated);
        return response()->json($restaurant);
    }

    // DELETE - видалити ресторан
    public function destroy(int $id): JsonResponse
    {
        $restaurant = Restaurant::find($id);
        if (!$restaurant) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $restaurant->delete();
        return response()->json(['message' => 'Deleted']);
    }
}