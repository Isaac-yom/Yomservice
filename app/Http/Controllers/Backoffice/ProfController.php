<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\ProfilUpdateRequest;

class ProfController extends Controller
{
    public function edit () {
        return view('backoffice.profile.edit');
    }

    public function update (ProfilUpdateRequest $request) 
    {
        $user = Auth::user();

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('photo')) {
            
            if ($user->photo && $user->photo !== 'images/admin.jpg') {
                Storage::disk('public')->delete(str_replace('storage/', '', $user->photo));
            }
    
            
            $path = $request->file('photo')->store('photos', 'public');
            $user->photo = 'storage/' . $path; 
        } 
    
        if ($request->filled('current_password') && $request->filled('password')) {
            if (Hash::check($request->current_password, $user->password)) {
                $user->password = Hash::make($request->password);
            } else {
                return back()->withErrors(['current_password' => 'Ancien mot de passe incorrect.']);
            }
        }

        $user->save();

        return back()->with('success', 'Profil mis à jour avec succès.');
    }
}
    

