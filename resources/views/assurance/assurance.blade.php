@extends('header')

@section('content')
    <a href="{{route('pageAddAssurance')}}" class="btn btn-primary mt-5"> Ajouter Une assurance</a><br>
    <table class="table table-striped mt-5">

    <tr>
        <td>Id</td>
        <td>Libelle</td>
        <td>Montant</td>
        <td>Bonus</td>
        <td>Type d'assurance</td>
        <td>Action 1</td>
        <td>Action 2</td>

    </tr>
    @foreach($assurs as $a)

        <tr>
            <td >{{$a->id}}</td>
            <td>{{$a->libelle}}</td>
            <td>{{$a->montant}}</td>
            <td>{{$a->bonus}}</td>
            <td>{{$a->type->libelle}}</td>
            <td>
                <form method="post" action="{{route('supAssurance',[$a->id])}}">
                    @csrf
                    @method('DELETE')
                <button type="submit" class="btn btn-danger"> Supprimer </button>

                </form>
            </td>
            <td>
                <a href="{{route('pageEditAssurance',[$a->id])}} " class="btn btn-primary ">Modifier</a>
            </td>
        </tr>

    @endforeach
</table>
    {{$assurs->links()}}
@endsection
