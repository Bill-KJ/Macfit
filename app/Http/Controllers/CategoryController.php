<?php

namespace App\Http\Controllers;

use App\Models\category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function createCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:categories,name',
            'description' => 'nullable|string|max:1000',
        ]);

        $category = new category();
        $category->name = $validated['name'];
        $category->description = $validated[('description')];

        try {
            $category->save();
            return response()->json($category);
        } 
        catch (\Exception $exception) {
            return response([
                'error' => 'failed to save category',
                'message' => $exception->getMessage()
            ]);
        }
    }

    public function readAllCategorys()
    {
        try {
             $categories = Category::all();
            
            
            return response()->json($categories);
        }
         catch (\Exception $exception) {
            return response()->json([
                'error' => 'Failed to fetch categories',
                'message' => $exception->getMessage()
            ], 500);
        }
    }

    public function readCategory($id)
    {
        try {
            $category = Category::findOrFail($id);
            return response()->json($category);
        } catch (\Exception $exception) {
            return response([
                'error' => 'failed to fetch category',
                'message' => $exception->getMessage()
            ]);
        }
    }

    public function updateCategory(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string|max:1000',
        ]);
        try {
            $existingCategory = Category::findOrFail($id);

            $existingCategory->name = $validated["name"];
            $existingCategory->description = $validated['description'];
            $existingCategory->save();
            return response()->json($existingCategory);
        } catch (\Exception $exception) {
            return response([
                'error' => 'failed to update category',
                'message' => $exception->getMessage()
            ]);
        }
    }


    public function deleteCategory($id)
    {
        try {
            $category = Category::findOrFail($id);
            $category->delete();
            return response("Category delted successfully");
        } catch (\Exception $exception) {
            return response()->json([
                'error' => "failed to fetch the category.",
                'message' => $exception->getMessage()
            ]);
        }
    }
}
