<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bien;

class FavorisController extends Controller
{
    public function favoris(Request $request)
    {
        $ids = explode(',', $request->query('ids', ''));
        
        
        $ids = array_filter($ids, function($id) {
            return is_numeric($id) && $id > 0;
        });
        
        $biens = Bien::whereIn('id', $ids)->get();
        return view('favoris', compact('biens'));
    }
}
