@extends('header')
@section('content')
<form class="mt-5" action="{{route($a->id?'editAssurance':'upgradedAssurance')}}" method="post" enctype="multipart/form-data">
    @csrf
    @method($a->id?'PUT':'POST')
    <div class="form-group">
        <input type="number" class="form-control "  name = " id"  value="{{$a->id}}" hidden>
    </div>
    <div class="form-group">
        <label for="image">{{$a->id? "Modifier l'image":'Choisir une image'}} </label>
        <input type="file" class="form-control" name="image" accept=".jpg,.jpeg,.png,.pdf" >
    </div>
    <div class="form-group">
        <label for="lib">Libellé</label>
        <input type="text" class="form-control @error('libelle') is-invalid @enderror"  name = "libelle"  value="{{$a->id? $a->libelle:old('libelle')}}" >
        @error('libelle')
        <div class="text text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label for="montant">Montant</label>
        <input type="number" class="form-control @error('montant') is-invalid @enderror"  name = "montant"  value="{{$a->id? $a->montant:old('montant')}}" >
        @error('montant')
        <div class="text text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label for="bonus">Bonus</label>
        <input type="number" class="form-control @error('bonus') is-invalid @enderror"  name = " bonus"  value="{{$a->id? $a->bonus:old('bonus')}}" >
        @error('bonus')
        <div class="text text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div>
        <select class="form-control @error('type') is-invalid @enderror" name="type_assurance">
            @foreach($types as $type)
                <option value="{{$type->id}}" @if($a->type_assurance)  selected @endif>{{$type->libelle}}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">{{$a->id ? 'Modifier':'Ajouter'}}</button>
</form>
@endsection
