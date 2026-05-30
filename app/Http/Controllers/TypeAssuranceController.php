<?php

namespace App\Http\Controllers;

use App\Models\TypeAssurance;
use Illuminate\Http\Request;

class TypeAssuranceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $typeAssurances = TypeAssurance::all();
        return view('typeAssurance.typeAssurance',['type' => $typeAssurances] ,compact('typeAssurances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $type = new TypeAssurance();
        return view('typeAssurance.ajoutEtModifType',['t'=>$type],compact('type'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required|unique:type_assurances'
        ]);
        $type = new TypeAssurance();
        $type ->libelle =$request['libelle'];
        $type ->save();
        return redirect('gestionType');

    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $type = TypeAssurance::find($id);
        return $type;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $type = $this->show($id);
        return view('typeAssurance.ajoutEtModifType',['t' =>$type]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'libelle' => 'required|unique:type_assurances'
        ]);
        $type = $this->show($request['id']);
        $type ->libelle =$request['libelle'];
        $type ->save();
        return redirect('gestionType');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $type = $this->show($id);
        $type->delete();
        return redirect('gestionType');
    }

    public function association(int $id){
        $typeAssurance = TypeAssurance::find($id);
        $types = $typeAssurance->assurance()->paginate(5);
        return view('typeAssurance.assuranceassocie',['types' => $types,'libelle' => $typeAssurance->libelle] );
    }
}
