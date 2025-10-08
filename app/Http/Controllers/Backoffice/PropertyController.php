<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Http\Requests\Backoffice\PropertyFromRequest;

class PropertyController extends Controller
{
    /* Pour la statut */
    public function updateStatut(Request $request, $id) {
        $property = Property::findOrFail($id);
        $property->statut = $request->statut;
        $property->save();

        return back()->with('success', 'Statut mise à jour.');
    }

    public function index()
    {
        return view('backoffice.admin.index', [
            'properties' => Property::orderby('created_at', 'desc')->paginate(10)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('demande', [
            'property' => new Property()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PropertyFromRequest $request)
    {
        $property = Property::create($request->validated());
        return redirect()->route('request.confirmation')->with('success', 'Votre demande a été bien envoyé !');
    }

   

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Property  $property)
    {
        $property->delete();
        return to_route('backoffice.property.index')->with('success', 'Le bien a été bien supprimé.'); 
    }
}
