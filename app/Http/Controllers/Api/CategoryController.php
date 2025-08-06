<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index() {
        $categories = Category::all();

        return response()->json([
            'categories' => $categories
        ]);
        
    }

    public function store (Request $request) {
        $request->validate([
            'name' => 'required | string',
            'tenant_id' => 'required',
        ]);

        $category = Category::create([
            'name' => $request->name,
            'tenant_id' => $request->tenant_id
        ]);

        return response()->json([
            'meassage' => 'تم اضافة التصنيف بنجاح',
            'category' => $category
        ]);
    }

    public function show() {

    }

    public function update(Request $request, Category $id) {
        $data = $request->validate([
            'name' => 'required',
            'tenant_id' => 'required'
        ]);

        $category = Category::findOrFail($id);

        $category->update($data);

        return response()->json([
            'message' => 'تم تعديل التصنيف بنجاح'
        ]);
    }

    public function destroy(Category $category) {
        $cat = Category::findOrFail($category->id);

        $cat->delete();

        return response()
        ->json([
            'message' => 'تم حذف التصنيف بنجاح'
        ]);
    }
}
