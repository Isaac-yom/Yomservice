<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bien;
use App\Models\Message;
use App\Models\Property;

class DashboardController extends Controller
{
    public function index ()
    {
        $totalBiens =  Bien::count();
        $totalMessages = Message::count();
        $totalDemandes = Property::count();
        
        return view('backoffice.dashboard', compact('totalBiens', 'totalMessages', 'totalDemandes'));
    }
}
