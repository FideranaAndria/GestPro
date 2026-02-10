@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-edit"></i> Modifier le Client</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('clients.update', $client->id) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="Nom" class="form-label">Nom *</label>
                                <input type="text" class="form-control @error('Nom') is-invalid @enderror" 
                                       id="Nom" name="Nom" value="{{ old('Nom', $client->Nom) }}" required>
                                @error('Nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="Email" class="form-label">Email *</label>
                                <input type="email" class="form-control @error('Email') is-invalid @enderror" 
                                       id="Email" name="Email" value="{{ old('Email', $client->Email) }}" required>
                                @error('Email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="Contact" class="form-label">Contact *</label>
                                <input type="text" class="form-control @error('Contact') is-invalid @enderror" 
                                       id="Contact" name="Contact" value="{{ old('Contact', $client->Contact) }}" required>
                                @error('Contact')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="Adresse" class="form-label">Adresse *</label>
                                <input type="text" class="form-control @error('Adresse') is-invalid @enderror" 
                                       id="Adresse" name="Adresse" value="{{ old('Adresse', $client->Adresse) }}" required>
                                @error('Adresse')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- NOUVEAUX CHAMPS NIF ET STAT -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nif" class="form-label">NIF</label>
                                <input type="text" class="form-control @error('nif') is-invalid @enderror" 
                                       id="nif" name="nif" value="{{ old('nif', $client->nif) }}">
                                @error('nif')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="stat" class="form-label">STAT</label>
                                <input type="text" class="form-control @error('stat') is-invalid @enderror" 
                                       id="stat" name="stat" value="{{ old('stat', $client->stat) }}">
                                @error('stat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('clients.index') }}" class="btn btn-secondary me-md-2">Annuler</a>
                            <button type="submit" class="btn btn-warning">Mettre à jour</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection