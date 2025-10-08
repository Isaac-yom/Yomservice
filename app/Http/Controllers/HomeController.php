<?php

namespace App\Http\Controllers;
use App\Models\Bien;
use App\Models\Category;
   
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index () {
        $category = Category::where('name', 'Home')->first();

        if(!$category){
            abort('404', 'Categorie introuvable');
        }

        $biens = Bien::where('category_id', $category->id)->latest()->get();
        return view('welcome', ['biens' => $biens ]);
    }
}
