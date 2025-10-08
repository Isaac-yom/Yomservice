<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Bien;

class terrainController extends Controller
{
    public function index () {
        $category = Category::where('name', 'Terrain à vendre')->first();

        if(!$category){
            abort('404', 'Categorie introuvable');
        }

        $biens = Bien::where('category_id', $category->id)->latest()->get();

        return view('terrain', compact('biens'));
    }
}
