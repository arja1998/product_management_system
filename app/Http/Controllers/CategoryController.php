<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;



class CategoryController extends Controller
{
    /**
     * List categories
     */
    public function index()
    {
        return view('categories.index', [
            'categories' => Category::latest()->get()
        ]);
    }

    /**
     * Store new category
     */
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name'
        ]);

        Category::create([
            'name' => $request->name
        ]);

        return back();
    }

    /**
     * Delete category
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return back();
    }
}


