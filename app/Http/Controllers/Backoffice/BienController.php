<?php

namespace App\Http\Controllers\Backoffice;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bien;
use App\Models\Category;
use App\Http\Requests\Backoffice\BienFormRequest;

class BienController extends Controller
{
   
    public function index()
    {
        return view('backoffice.properties.index', [
            'biens' => Bien::orderby('created_at', 'desc')->paginate(10)
        ]);
    }

   
    public function create()
    {
        return view('backoffice.properties.create', [
            'bien' => new Bien(),
            'categories' => Category::all()
        ]);
    }
 
    public function store(BienFormRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $data['image'] = $filename; 
        }
    

        /* POUR LES IMAGES SUPPLEMENTAIRES */

        $images = [];
        if($request->hasFile('images')) {
            foreach($request->file('images') as $file) {
                $hash = md5_file($file->getRealPath());
                $extension = $file->getClientOriginalExtension();
                $imageName = $hash . '.' . $extension;
            
                if (!file_exists(public_path('images/' . $imageName))) {
                    $file->move(public_path('images'), $imageName);
                }
            
                $images[] = $imageName;
            }
            
        }

        // On les stock au tableau de donnée
        $data['images'] = $images;

        //* On enregistre tout d'un coup 
        Bien::create($data);


      /*  $bien = Bien::create($request->validated()); */
        return to_route('backoffice.bien.index')->with('success', 'Le Bien a été bien enregistré');
    }

    
    public function edit(Bien $bien)
    {
        return view('backoffice.properties.create', [
            'bien' => $bien,
            'categories' => Category::all()
        ]);
    }
   
    public function update(BienFormRequest $request, Bien $bien)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            
            if ($bien->image && file_exists(public_path('images/' . $bien->image))) {
                unlink(public_path('images/' . $bien->image));
            }
    
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $imageName);
          
            $data['image'] = $imageName;
        }
    
        $bien->update($data);

      /*  $bien -> update($request->validated()); */
        return to_route('backoffice.bien.index')->with('success', 'Le bien a été bien modifier');
    }

    
    public function destroy(Bien $bien)
    {
        $bien->delete(); 
        return to_route('backoffice.bien.index')->with('success', 'Le Bien a été bien supprimer');
    }
}
