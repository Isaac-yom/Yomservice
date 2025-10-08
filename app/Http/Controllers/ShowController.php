<?php

namespace App\Http\Controllers;
use App\Models\Bien;

use Illuminate\Http\Request;

class ShowController extends Controller
{
    public function show(Bien $bien) {
        return view('show', compact('bien'));
    }
}
