@extends('header')
@section('content')
    <a href="{{route('pageAddType')}}" class="btn btn-primary mt-5"> Ajouter un type</a>
<table class="table table-striped mt-5">
    <tr>
        <th>Id</th>
        <th>Libellé</th>
        <th>Actions</th>
        <th>Action 2</th>
        <th>Action 3</th>
    </tr>
    @foreach($type as $t)
        <tr>
            <td> {{$t->id}}</td>
            <td> {{$t->libelle}}</td>
            <td>
                <form action="{{route('deleteType',[$t->id])}}" method="post" class="mb-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </form>
            </td>
            <td>
                <a href="{{route('pageEditType',[$t->id])}}" class="btn btn-primary"> Modifier</a>
            </td>
            <td>
                <a href="{{route('pageAssuranceAssocie',[$t->id])}} " class="btn btn-info ">Details</a>
            </td>


        </tr>

    @endforeach
    <tr></tr>
</table>
@endsection
