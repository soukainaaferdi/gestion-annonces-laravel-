@extends('layouts.layout')
@section('title','ajouter')
@section('content')


<form action="{{ route('annonce.update', $annonce->id) }}" method="POST"  enctype="multipart/form-data">
    
    @csrf
    @method('PUT')
    <h1>Edit annonce</h1>

    
                <div class="mb-3">
                    <label for="titre" class="form-label">Titre</label>
                    <input type="text" name="titre" id="titre" class="form-control @error('titre') is-invalid @enderror" value="{{ old('titre',$annonce->titre ?? '') }}"/>
                    @error('titre')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
    
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <input type="text" name="description" id="description" class="form-control @error('description') is-invalid @enderror" value="{{ old('description',$annonce->description ?? '') }}"/>
                    @error('description')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
    
                    <div class="mb-3">
                    <label for="type" class="form-label">Type</label>
                    <select name="type" id="type" class="form-control @error('type') is-invalid @enderror">
                        <option value="">Appartement</option>
                        <option value="Appartement" {{ old('type') == 'Appartement' ? 'selected' : '' }}>Appartement</option>
                        <option value="Maison" {{ old('type') == 'Maison' ? 'selected' : '' }}>Maison</option>
                        <option value="Terrain" {{ old('type') == 'Terrain' ? 'selected' : '' }}>Terrain</option>
                    </select>
                    @error('type')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                     <div class="mb-3">
                    <label for="ville" class="form-label">Ville</label>
                    <input type="text" name="ville" id="description" class="form-control @error('ville') is-invalid @enderror" value="{{ old ('ville', $annonce->ville ?? '') }}"/>
                    @error('ville')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                     <div class="mb-3">
                    <label for="Superficie" class="form-label">Superficie</label>
                    <input type="text" name="Superficie" id="Superficie" class="form-control @error('Superficie') is-invalid @enderror" value="{{ old('Superficie',$annonce->Superficie ?? '') }}"/>
                    @error('Superficie')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                
               <div class="mb-3 ">
    <label class="form-label">Etat</label>

    <div class="form-check">
        <input type="radio" name="etat" id="etat_neuf"
               value="Neuf"
               class="form-check-input @error('etat') is-invalid @enderror"
               {{ old('etat') == 'Neuf' ? 'checked' : '' }}>
        <label for="etat_neuf" class="form-check-label">Neuf</label>
    </div>

    <div class="form-check">
        <input type="radio" name="etat" id="etat_ancien"
               value="Ancien"
               class="form-check-input @error('etat') is-invalid @enderror"
               {{ old('etat') == 'Ancien' ? 'checked' : '' }}>
        <label for="etat_ancien" class="form-check-label">Ancien</label>
    </div>

    @error('etat')
        <span class="invalid-feedback d-block">{{ $message }}</span>
    @enderror
</div>

            <div class="mb-3">
                <label for="prix" class="form-label">prix</label>
                <input type="number" name="prix" id="prix" class="form-control @error('prix') is-invalid @enderror">
                @error('prix')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
                    <div class="mb-3">
        <label class="form-label">Image</label>
        <input type="file" name="image" class="form-control">
        @if($annonce->image)
            <img src="{{ asset('image/'.$annonce->image) }}" width="120" class="mt-2">
        @endif
                <button class="btn btn-primary">Ajouter</button>
                </div>
    
    
    
</form>

@endsection