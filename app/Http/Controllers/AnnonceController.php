<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use Illuminate\Http\Request;

class AnnonceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $annonces=Annonce::all();
        return view('annonce.index',compact('annonces'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('annonce.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $validated = $request->validate([
            'titre' => 'required|string|max:100',
            'description' => 'required|string|max:100',
            'type' => 'required|in:Appartement,Maison,Terrain',
            'ville' => 'required| string|min:6',
            'Superficie' => 'required|numeric|min:0',
            'etat' => 'required|in:Neuf,Ancien',
            'prix' => 'required|decimal:0,2',
            'image'=>'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);
        $filename = null;
          if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('image'), $filename); 
         }
        $annonce = new Annonce([
            'titre' => $request->titre,
            'description' => $request->description,
            'type' => $request->type,
            'ville' =>$request->ville,
            'Superficie' => $request->Superficie,
            'etat' => $request->etat,
            'prix' =>$request->prix,
            'image' => $filename,
        ]);
        $annonce->save();
         return redirect()->route('annonce.index')->with('succes','annonce ajoute avec succres');
    }

    /**
     * Display the specified resource.
     */
    public function show(Annonce $annonce)
    {
        //
         return view('annonce.show',compact('annonce'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Annonce $annonce)
    {
          return view('annonce.edit',compact('annonce'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Annonce $annonce)
    {
        //
        $validated= $request->validate([
            'titre' => 'required|string|max:100',
            'description' => 'required|string|max:100',
            'type' => 'required|in:Appartement,Maison,Terrain',
            'ville' => 'required| string',
            'Superficie' => 'required|numeric|min:0',
            'etat' => 'required|in:Neuf,Ancien',
            'prix' => 'required|decimal:0,2',
            'image' => 'nullable|image'
            
            ]);
            if($request->hasFile('image')){
                $file = $request->file('image');
                $filename = time().'_'.$file->getClientOriginalName();
                $file->move(public_path('image'), $filename);
                $validated['image'] = $filename;
}
            $annonce->update($validated);
            return redirect()->route('annonce.index')->with('success', 'Annonce modifiee avec succes');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Annonce $annonce)
    {
         $annonce->delete();
        return redirect()->route('annonce.index')->with('success', 'Annonce supprime avec succes');
    }

    public function dashboard()
{
    $stats = [
        'total'=> Annonce::count(),
        'prix_total'=> Annonce::sum('prix'),
        'prix_moyen' => Annonce::avg('prix'),
        'Superficie_totale' => Annonce::sum('Superficie'),
    ];

    return view('annonce.dashboard', compact('stats'));
}
}
