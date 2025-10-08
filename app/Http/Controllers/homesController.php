<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Bien;

class homesController extends Controller
{
    public function index () {
       $category = Category::where('name', 'Maison à vendre')->first();
       
        if(!$category) {
           abort('404', 'Catégorie introuvable');
        }

        $biens = Bien::where('category_id', $category->id)->latest()->get();

        return view('homs', compact('biens'));
    }
}
