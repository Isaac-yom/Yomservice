@extends('backoffice.layout')

@section('title', $bien->exists ? "Editer un bien" : "Créer un bien" )

@section('content')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600&display=swap');
        body {
            background-color: #F4F1F8;
        }

        h4 {
            font-family: "Syne", sans-serif;
        }
    </style>

    @if($bien->exists)
        <h4 class="my-4 text-center text-primary">Modifier le bien</h4>
    @else
        <h4 class="my-4 text-center text-primary">Ajouter un bien immobilier</h4>
    @endif 


    <form action="{{ route($bien->exists ? 'backoffice.bien.update' : 'backoffice.bien.store', $bien) }}" method="post" enctype="multipart/form-data" class="form-admin">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        @csrf

        @method($bien->exists ? 'put' : 'post')

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <input type="text" name="status" id="status" class="form-control" value="{{ old('status', $bien->status ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label for="localisation" class="form-label">Localisation</label>
            <input type="text" name="localisation" id="localisation" class="form-control" value="{{ old('localisation', $bien->localisation ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label for="categoty-id" class="form-label">Catégorie</label>
            <select name="category_id" id="category_id" class="form-select" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" rows="5" required>{{ old('description', $bien->description ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Prix</label>
            <input type="number" id="price" name="price" class="form-control" value="{{ old('price', $bien->price ??  '') }}" required>
        </div>

        @if($bien->exists && $bien->image)
        <div class="mb-3">
            <label for="image" class="form-label">Ancienne image</label>
            <img src="{{ asset('images/' . $bien->image) }}" alt="" width="300" class="rounded shadow ms-4">
        </div>
        @endif
        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            <input type="file" name="image" id="image" class="form-control" {{ $bien -> exists ? '' : 'required' }}>
        </div>
        
        <div class="mb-3">
            <label for="area" class="form-label">Superficie</label>
            <input type="number" name="area" id="area" class="form-control" value="{{ old('area', $bien->area ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label for="rooms" class="form-label">Le nombre de pièces</label>
            <input type="number" name="rooms" id="rooms" class="form-control" value="{{ old('rooms', $bien->rooms ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label for="images" class="form-label">Images supplémentaires</label>
            <input type="file" name="images[]" id="images" multiple class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">
            @if($bien->exists)
                Modifier le bien
            @else
                Créer un bien 
            @endif
        </button>
    </form>
@endsection