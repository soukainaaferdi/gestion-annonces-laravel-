@extends('layouts.layout')

@section('content')
<a href="{{route('annonce.create')}}" class="btn btn-primary">Nouvelle annonce</a>
<div class="container mt-4">
    <h2 class="mb-4 ">Gestion Immobiliere</h2>

   

       
        <div class="row">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Annonces</h6>
                    <h3 >
                        {{ $stats['total'] }}
                    </h3>
                </div>
            </div>
        </div>

        
        <div class="row">
            <div class="card  shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Valeur Totale</h6>
                    <h3 >
                        {{ number_format($stats['prix_total'],2) }} DH
                    </h3>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="card  shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Prix Moyen</h6>
                    <h3 >
                        {{ number_format($stats['prix_moyen'],2) }} DH
                    </h3>
                </div>
            </div>
        </div>

        
        <div class="row">
            <div class="card  shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Superficie Totale</h6>
                    <h3 >
                        {{ $stats['Superficie_totale'] }} m²
                    </h3>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection