<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssuranceRequest;
use App\Models\Assurance;
use App\Models\TypeAssurance;
use Illuminate\Http\Request;

class AssuranceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $assurances = Assurance::orderBy('id','DESC')->paginate(5);
        $typesAssurances = TypeAssurance::all();
        return view('assurance.assurance',['assurs'=>$assurances,'types'=>$typesAssurances]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $assurance = new Assurance();
        $types = TypeAssurance::all();
        return view('assurance.ajoutetmodif',['a'=>$assurance,'types'=>$types]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AssuranceRequest $request)
    {
       $assurance = $request->validated();
       Assurance::create($assurance);

       /* $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,pdf,svg|max:2048',
            'type'=>'required',
            'libelle'=>'required|string',
            'montant'=>'required',
            'bonus'=>'required|max:10'
        ]);
        $assurance = new Assurance();
        $assurance->libelle = request('libelle');
        $assurance->montant = request('montant');
        $assurance->bonus = request('bonus');
        $assurance->type_assurance=request('type');
        $assurance->image = request('image')->store('assurances','public');
        $assurance->save();*/
        return redirect('/');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $assurance = Assurance::find($id);
        $types = TypeAssurance::all();
        return view('assurance.ajoutetmodif',['a'=>$assurance,'types'=>$types]);
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AssuranceRequest $request)
    {
        $assurance = $request->validated();
        $assurance['id'] = $request->get('id');
       /* $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,pdf,svg|max:2048',
            'type'=>'required',
            'libelle'=>'required|string',
            'montant'=>'required',
            'bonus'=>'required|max:10'
        ]);*/
        $assurance->update($assurance);

        /*$assurance = Assurance::find($request['id']);
        $assurance->libelle = $request['libelle'];
        $assurance->montant = $request['montant'];
        $assurance->bonus = $request['bonus'];
        $assurance->type_assurance = $request['type'];
        $assurance->image = request('image')->store('assurances','public');
        $assurance->save();*/
        return redirect('/');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Assurance::destroy($id);
        return redirect('/');
    }
}
