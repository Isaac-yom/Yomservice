@extends('backoffice.layout')

@section('content')

    <style>
        body {
            background-color: #F4F1F8;
        }
    </style>
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <h4 class="text-center mb-3 text-secondary">Changer mon profile</h4>

    <form class="form-admin" action="{{ route('backoffice.profil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <img src="{{ asset(Auth::user()->photo ?? 'images/admin.jpg') }}" alt="" class="rounded-circle mb-3" width="100" height="100">
            <input type="file" name="photo" class="form-control">
        </div>

        <div class="mb-3">
            <input type="text" name="name" class="form-control" value="{{ Auth::user()->name }}">
        </div>

        <div class="mb-3">
            <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}">
        </div>

        <div class="mb-3">
            <input type="text" class="form-control" value="{{ Auth::user()->role }}" disabled>
        </div>

        <div class="mb-3">
            <input type="password" name="current_password" class="form-control" placeholder="Ancien mot de passe">
        </div> 

        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Nouveau mot de passe">
        </div>

        <div class="mb-3">
            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirmer le mot de passe">
        </div>

        <button class="btn btn-primary" type="submit">Mettre à jour</button>
    </form>
@endsection