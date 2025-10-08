@extends('backoffice.layout')

@section('content')

    <style>
        body {
            background-color: #F4F1F8;
        }
    </style>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="text-secondary">Liste des catégories</h4>
        <a class="btn btn-primary" href="{{ route('backoffice.category.create') }}">Ajouter une catégorie</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
        </div>
    @endif

    <div id="delete-alert" class="alert alert-warning d-none" role="alert">
        Êtes-vous sur de vouloir supprimer cette catégorie ? 
        <div class="mt-2">
            <button id="confirm-delete" class="btn btn-danger btn-sm">Oui, supprimer</button>
            <button id="cancel-delete" class="btn btn-secondary btn-sm">Annuler</button>
        </div>
    </div>

    <table class="table table-responsive mt-4 table-bordered table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td class="d-flex gap-3 justify-content-end">
                        <a href="{{ route('backoffice.category.edit', $category) }}" class="btn-sm btn btn-primary">Modifier</a>
                        <form action="{{ route('backoffice.category.destroy', $category) }}" method="post">
                            @csrf
                            @method("delete")
                           <!--- <button type="button" class="btn btn-danger btn-sm btn-delete">Supprimer</button> -->
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $categories->links('pagination::bootstrap-4') }}
    
    <script>
        const buttons = document.querySelectorAll('.btn-delete');
        const alertBox = document.getElementById('delete-alert');
        const confirmButton = document.getElementById('confirm-delete');
        const deleteButton = document.getElementById('cancel-delete');

        let currentForm = null;

        buttons.forEach(button => {
            button.addEventListener('click', () => {
                currentForm = button.closest('form');
                alertBox.classList.remove('d-none');
            });
        });

        confirmButton.addEventListener('click', () => {
            if(currentForm){
                currentForm.submit();
            }
        });

        deleteButton.addEventListener('click', () => {
            alertBox.classList.add('d-none');
        });
    </script>

@endsection