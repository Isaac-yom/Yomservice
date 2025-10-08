<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Option;
use App\Http\Requests\Backoffice\OptionFromRequest;

class OptionController extends Controller
{

    public function index()
    {
        return view('backoffice.options.index', [
            'options' => Option::orderby('created_at', 'desc')->paginate(10)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('contact', [
            'option' => new Option()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OptionFromRequest $request)
    {
        $option = Option::create($request->validated());
        return redirect()->route('option.confirmation')->with('success', 'Votre demande a été bien envoyé !');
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
    public function destroy(Option  $option)
    {
        $option->delete();
        return to_route('backoffice.option.index')->with('success', 'Bien supprimer.'); 
    }
}
