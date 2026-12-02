<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Category};
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', ['categories' => Category::withCount('events')->orderBy('name')->get()]);
    }

    public function store(Request $r)
    {
        $c = Category::create($r->validate(['name' => 'required|string|max:60|unique:categories,name']));
        ActivityLog::record('category.create', "Menambah kategori {$c->name}");
        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function destroy(Category $category)
    {
        if ($category->events()->exists()) return back()->with('error', 'Kategori masih dipakai event.');
        ActivityLog::record('category.delete', "Menghapus kategori {$category->name}");
        $category->delete();
        return back()->with('success', 'Kategori dihapus.');
    }
}
