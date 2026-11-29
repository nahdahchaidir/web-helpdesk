<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('categories.index', ['categories' => Category::withCount('tickets')->orderBy('name')->get()]);
    }

    public function store(Request $r)
    {
        Category::create($r->validate(['name' => 'required|string|max:60|unique:categories,name']));
        return back()->with('ok', 'Kategori ditambahkan.');
    }

    public function update(Request $r, Category $category)
    {
        $category->update($r->validate(['name' => 'required|string|max:60|unique:categories,name,'.$category->id]));
        return back()->with('ok', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->tickets()->exists()) return back()->with('err', 'Kategori masih dipakai tiket.');
        $category->delete();
        return back()->with('ok', 'Kategori dihapus.');
    }
}
