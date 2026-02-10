@extends('layouts.auth')

@section('title', 'Connexion - GestPro')

@section('content')
<div class="logo">
    <h1>GestPro</h1>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle me-2"></i>
        {{ $errors->first() }}
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf
    
    <!-- Email -->
    <div class="mb-4">
        <label for="email" class="form-label fw-bold">
            <i class="me-2"></i>Email
        </label>
        <input type="email" class="form-control" id="email" name="email" 
               value="{{ old('email') }}" required autofocus
               placeholder="exemple@gmail.com">
        <div class="form-text">Insérer votre adresse email</div>
    </div>
    
    <!-- Mot de passe -->
    <div class="mb-4">
        <label for="password" class="form-label fw-bold">
            <i class="me-2"></i>Mot de passe
        </label>
        <input type="password" class="form-control" id="password" name="password" 
               required placeholder="*******">
        <div class="form-text">Insérer votre mot de passe</div>
    </div>
    
    <!-- Bouton de connexion -->
    <div class="d-grid gap-2 mb-4">
        <button type="submit" class="btn btn-login text-white">
            <i class="fas fa-sign-in-alt me-2"></i>Se connecter
        </button>
    </div>
    
   
</form>
@endsection