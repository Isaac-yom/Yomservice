<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Bien;

use Illuminate\Http\Request;

class louerController extends Controller
{
    public function index () {
        $category = Category::where('name', 'À louer')->first();

        if(!$category) {
            abort('404', 'Catégorie introuvable');
        }

        $biens = Bien::where('category_id', $category->id)->latest()->get();

        return view('louer', compact('biens'));
    }
}
