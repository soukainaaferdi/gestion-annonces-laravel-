@extends('layouts.layout')
@section('title',$annonce->id)
@section('content')
<div class="card shadow mx-auto">
<h2>Details annonce</h2>
<p> titre: {{$annonce->titre}}</p>
<p>  description: {{$annonce->description}}</p>
<p>type: {{$annonce->type}}</p>
<p>ville: {{$annonce->ville}}</p>
<p>superficie: {{$annonce->Superficie}}</p>
<p>etat: {{$annonce->etat}}</p>
<p>prix: {{$annonce->prix}}</p>

<a href="{{route('annonce.index')}}" class="btn btn-secondary">Retour</a>
</div>
@endSection