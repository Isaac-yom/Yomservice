<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Bien;

class appartementController extends Controller
{
    public function index () {
        $category = Category::where('name', 'Appartement à louer')->first();

        if(!$category) {
            abort('404', 'La catégorie est introuvable');
        }

        $biens = Bien::where('category_id', $category->id)->latest()->paginate(12);
        return view('appartement', compact('biens'));
    }
}
