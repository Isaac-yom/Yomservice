@extends('backoffice.layout')

@section('content')

    <style>
        body {
            background-color: #F4F1F8;
            overflow: hidden;
        }
    </style>

    <div class="d-flex justify-content-between align-items-center">
        <h4 class="mt-5 mb-4 text-secondary">Liste des biens immobiliers</h4>
        <a class="btn btn-primary" href="{{ route('backoffice.bien.create') }}">Ajouter un bien</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible">
            {{ (session('success')) }}
            <button class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
        </div>
    @endif

    <div id="delete-alert" class="alert alert-warning d-none mt-2" role="alert">
        Êtes-vous sur de vouloir supprimer ce bien ? 
        <div class="mt-2">
            <button id="confirm-delete" class="btn btn-danger btn-sm">Oui, supprimer</button>
            <button id="cancel-delete" class="btn btn-secondary btn-sm">Annuler</button>
        </div>
    </div>

    <table class="table table-responsive table-hover table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Status</th>
                <th>Description</th>
                <th>Prix</th>
                <th>Localisation</th>
                <th>Superficie</th>
                <th>Pièces</th>
                <th>Image</th>
                <th>Crée le</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($biens as $bien)
                <tr>
                    <td>{{ $bien->id }}</td>
                    <td>{{ $bien->status }}</td>
                    <td>{{ Str::limit($bien->description, 60) }}</td>
                    <td>{{ number_format($bien->price, 0, ',', ' ') }} FCFA</td>
                    <td>{{ $bien->localisation }}</td>
                    <td>{{ $bien->area }}</td>
                    <td>{{ $bien->rooms }}</td>
                    <td>
                        @if($bien->image)
                            <img src="{{ asset('images/' . $bien->image ) }}" alt="Image" width="50" height="50" class="rounded-circle shadow-sm">
                        @else
                            Aucune image
                        @endif
                    </td>

                    <td>{{ $bien->created_at->format('d/m/y') }}</td>
                    
                    <td>
                        <div class="d-flex justify-content-end gap-3">
                            <a href="{{ route('backoffice.bien.edit', $bien) }}" class="btn btn-sm btn-primary">Modifier</a>
                            <form action="{{ route('backoffice.bien.destroy', $bien) }}" method="post">
                                @csrf
                                @method("delete")
                                <button type="button" class="btn btn-sm btn-danger btn-delete">Supprimer</button>
                            </form>
                        </div>    
                    </td>
                      
                </tr>
            @endforeach
        </tbody>
    </table>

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
            if(currentForm) {
                currentForm.submit();
            }
        });

        deleteButton.addEventListener('click', () => {
            alertBox.classList.add('d-none');
        });

    </script>

    {{ $biens->links('pagination::bootstrap-4') }}
@endsection