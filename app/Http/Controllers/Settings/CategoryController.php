<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index()
    {
        return Inertia::render('settings/Categories', [
            'categories' => Category::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'color' => 'nullable|string',
            'icon' => 'nullable|string',
        ]);

        Category::create($validated);

        return back();
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'color' => 'nullable|string',
            'icon' => 'nullable|string',
        ]);

        $category->update($validated);

        return back();
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return back();
    }
}
