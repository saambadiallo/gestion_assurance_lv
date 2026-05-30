@extends('header')
@section('content')
    <form class="mt-5" action="{{route($t->id?'editType':'sauvegardeType')}}" method="post">
        @csrf
        @method($t->id?'PUT':'POST')
        <div class="form-group">
            <input type="number" class="form-control"  name = "id"  value="{{$t->id}}" hidden>
        </div>
        <div class="form-group">
            <label for="lib">Libellé</label>
            <input type="text" class="form-control"  name = "libelle"  value="{{$t->libelle}}" >
        </div>
        <button type="submit" class="btn btn-primary">{{$t->id ? 'Modifier':'Ajouter'}}</button>
    </form>
@endsection
