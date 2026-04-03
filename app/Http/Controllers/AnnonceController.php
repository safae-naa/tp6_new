<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Annonce;
use App\Http\Requests\AnnonceRequest;

class AnnonceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $annonces = Annonce::all();
        return view('annonce.index', compact('annonces'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('annonce.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AnnonceRequest $request)
    {
        $data = $request->validated();
        
        if($request->hasFile('photo')){
            $path = $request->file('photo')->store('images','public');
            $data['photo'] = $path;
        }
        
        Annonce::create($data);
        return redirect()->route('annonce.index')
            ->with('success','Annonce ajoutée avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $annonce = Annonce::findOrFail($id);
        return view('annonce.show', compact('annonce'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $annonce = Annonce::findOrFail($id);
        return view('annonce.edit', compact('annonce'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AnnonceRequest $request, string $id)
    {
        $annonce = Annonce::findOrFail($id);
        $data = $request->validated();
        
        if($request->hasFile('photo')){
            $path = $request->file('photo')->store('images','public');
            $data['photo'] = $path;
        }
        
        $annonce->update($data);

        return redirect()->route('annonce.index')
            ->with('success','Annonce modifiée avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Annonce::destroy($id);
        return redirect()->route('annonce.index');
    }
}
