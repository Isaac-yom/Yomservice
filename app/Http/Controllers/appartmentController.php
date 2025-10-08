<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Bien;

class appartmentController extends Controller
{
    public function index() {
        $category = Category::where('name', 'Appartement à vendre')->first();

        if(!$category) {
            abort('404', 'Categorie');
        }

        $biens =  Bien::where('category_id', $category->id)->latest()->get();

        return view('appartment', compact('biens'));
    }
}
