@extends('header')
@section('content')
    <h1> Liste des assurances de type {{$libelle}}</h1>
        <table class="table table-striped mt-5">

            <tr>
                <td>Id</td>
                <td>Libelle</td>
                <td>Montant</td>
                <td>Bonus</td>

            </tr>
            @foreach($types as $t)

                <tr>
                    <td >{{$t->id}}</td>
                    <td>{{$t->libelle}}</td>
                    <td>{{$t->montant}}</td>
                    <td>{{$t->bonus}}</td>
                </tr>

            @endforeach
        </table>
        {{$types->links()}}
@endsection
