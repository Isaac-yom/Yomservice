<?php

namespace App\Http\Controllers;
use \App\Http\Requests\RechercheBienRequest;
use Illuminate\Http\Request;
use App\Models\Bien;
use App\Models\Category;

class TypeController extends Controller
{
    public function rechercher(RechercheBienRequest $request)
    {
        $query = Bien::query();
        
        if ($request->filled('type') && $request->type !== 'Tous les biens') {
            $category = Category::where('name', $request->type)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }        
    

        $villes = Bien::select('localisation')->distinct()->pluck('localisation');
        if ($request->filled('localisation')) {
            $query->where('localisation', 'like', '%' . $request->localisation . '%');
        }
        
        if ($request->filled('offre') && $request->offre !== 'Tous') {
            $query->where('status', $request->offre);
        }        

        if ($request->filled('budget')) {
            switch ($request->budget) {
                case 'moins de 50M':
                    $query->where('price', '<', 50000);
                    break;
                case '50M-20M':
                    $query->whereBetween('price', [20000, 50000]);
                    break;
                case 'plus de 50M':
                    $query->where('price', '>', 50000);
                    break;
            }
        }

        $biens = $query->get(); 

        $categories = Category::all(); 
        return view('recherche.index', compact('biens', 'categories', 'villes'));        
    }
}

