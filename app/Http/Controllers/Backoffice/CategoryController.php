<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\Backoffice\CategoryFormRequest;

class CategoryController extends Controller
{
   
    public function index()
    {
        return view('backoffice.categories.index', [
            'categories' => Category::orderby('created_at', 'desc')->paginate(6)
            /* 'categories' => Category::orderby('created_at', 'desc')->get() */
        ]);
    }

   
    public function create()
    {
        return view('backoffice.categories.create', [
            'category' => new Category()
        ]);
    }

 
    public function store(CategoryFormRequest $request)
    {
        $category =  Category::create($request->validated());
        return to_route('backoffice.category.index')->with('success', 'Votre catégorie a été bien crée');
    }

    
  
    public function edit(Category $category)
    {
        return view('backoffice.categories.create', [
            'category' => $category
        ]);
    }

   
    public function update(CategoryFormRequest $request, Category $category)
    {
        $category -> update($request->validated());
        return to_route('backoffice.category.index')->with('success', 'Votre catégorie a été bien modifier');
    }

    
    public function destroy(Category $category)
    {
        $category->delete();
        return to_route('backoffice.category.index')->with('success', 'La catégorie a été bien supprimée');
    }
}
