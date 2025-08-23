<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $data = Category::all();
        $type_menu = 'dashboard';
        return view('admin.data_master.category.index', compact('user', 'data', 'type_menu'));
    }

    public function create()
    {
        $user = auth()->user();
        $type_menu = 'dashboard';
        return view('admin.data_master.category.create', compact('user', 'type_menu'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'status' => 'required',
        ]);

        Category::create([
            'name' => $request->name,
            'status' => $request->status,
        ]);

        return redirect('/admin/category')->with('success', 'Category created successfully');
    }

    public function edit($id)
    {
        $user = auth()->user();
        $data = Category::findOrFail($id);
        $type_menu = 'dashboard';
        return view('admin.data_master.category.edit', compact('user', 'data', 'type_menu'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'status' => 'required',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'status' => $request->status,
        ]);

        return redirect('/admin/category')->with('success', 'Category updated successfully');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect('/admin/category')->with('success', 'Category deleted successfully');
    }
}
