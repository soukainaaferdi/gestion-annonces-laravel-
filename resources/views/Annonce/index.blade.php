@extends('layouts.layout')
@section('title','')
@section('content')
<h1>Liste des annonces</h1>
  @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
<a href="{{route('annonce.create')}}" class="btn btn-primary">Nouvelle annonce</a>
<table class="table">
    <tr>
        <th>Titre</th>
        <th>Description</th>
        <th>Type</th>
        <th>Ville</th>
        <th>Superficie(m)</th>
        <th>Etat</th>
        <th>Prix(dhs)</th>
        <th>image</th>
    </tr>
    @foreach($annonces as $annonce)
    <tr>
        <td>{{$annonce->titre}}</td>
        <td>{{$annonce->description}}</td>
        <td>{{$annonce->type}}</td>
        <td>{{$annonce->ville}}</td>
        <td>{{$annonce->Superficie}}</td>
        <td>{{$annonce->etat}}</td>
        <td>{{$annonce->prix}}</td>
        <td>
        @if($annonce->image)
            <img src="{{ asset('image/'.$annonce->image) }}" width="100">
        @endif
       </td>
        <td class="d-flex gap-2">
        <a href="{{ route('annonce.show',$annonce->id) }}" class="btn btn-info">Afficher</a> 
        <a href="{{ route('annonce.edit', $annonce->id) }}" class="btn btn-warning">Modifier</a>
        <form action="{{ route('annonce.destroy', $annonce->id) }}" method="post" >
            @csrf
            @method('DELETE')
        <button type="submit" class="btn btn-danger" onclick="return confirm('ok')">
            Supprimer
        </button>
        </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection