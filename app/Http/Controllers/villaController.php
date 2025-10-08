<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Bien;

class villaController extends Controller
{
    public function index () {
        $category = Category::where('name', 'Villa, Bureaux, Boutiques')->first();

        if(!$category) {
            abort('404', 'Catégorie introuvable');
        }

        $biens = Bien::where('category_id', $category->id)->latest()->get();

        return view('villa', compact('biens'));
    }
}
