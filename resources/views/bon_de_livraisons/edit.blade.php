@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Editer le bon de livraison</h1>
    <form action="{{ route('bon_de_livraisons.update', $bonDeLivraison->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Livraison</label>
            <select name="livraison_id" class="form-control" required>
                @foreach($livraisons as $livraison)
                    <option value="{{ $livraison->id }}" {{ $livraison->id == $bonDeLivraison->livraison_id ? 'selected' : '' }}>
                        {{ $livraison->id }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" value="{{ $bonDeLivraison->date }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success mt-2">Mettre à jour</button>
    </form>
</div>
@endsection
