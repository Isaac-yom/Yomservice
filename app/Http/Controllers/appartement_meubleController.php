<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Bien;

class appartement_meubleController extends Controller
{
    public function index () {
        $category = Category::where('name', 'Appartements meublés')->first();

        if(!$category) {
            abort('404', 'Categorie introuvable');
        }

        $biens = Bien::where('category_id', $category->id)->latest()->get();

        return view('appartement_meuble', compact('biens'));
    }
}
