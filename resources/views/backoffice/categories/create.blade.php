@extends('backoffice.layout')

@section('title', $category->exists ? "Modifier la categorie" : "Ajouter une catégorie")

@section('content')
    @if($category->exists)
        <h4 class="my-4 text-secondary text-center">Modifier la categorie</h4>
    @else
        <h4 class="my-4 text-secondary text-center">Ajouter une catégorie</h4> 
    @endif  
    
    <form action="{{ route($category->exists ? 'backoffice.category.update' : 'backoffice.category.store', $category) }}" method="post" class="category-form shadow">

        @csrf
        @method($category->exists ? 'put' : 'post')

        <div class="mb-3">
            <label for="name" class="form-label">Nom</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $category->name ?? '') }}" required>
        </div>

        <button class="btn btn-primary">
            @if($category->exists)
                Modifier
            @else
                Créer
            @endif 
        </button>       
    </form>
@endsection