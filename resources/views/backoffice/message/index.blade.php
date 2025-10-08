@section('page-title', 'Messages')

@extends('backoffice.layout')

@section('content')
    <style>
        body {
            background-color: #F4F1F8;
        }
    </style>

    <h4 class="mb-3 text-secondary">Liste des biens intéressés par les utilisateurs.</h4>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible">
            {{ (session('success')) }}
            <button class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
        </div>
    @endif

    <div id="delete-alert" class="alert alert-warning d-none mt-2" role="alert">
        Êtes-vous sur de vouloir supprimer cette requête ? 
        <div class="mt-2">
            <button id="confirm-delete" class="btn btn-danger btn-sm">Oui, supprimer</button>
            <button id="cancel-delete" class="btn btn-secondary btn-sm">Annuler</button>
        </div>
    </div>

    <table class="table table-responsive table-hover table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Message</th>
                <th>Bien</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($messages as $message)
                <tr>
                    <td>{{ $message->id }}</td>
                    <td>{{ $message->name }}</td>
                    <td>{{ $message->prenom }}</td>
                    <td>{{ $message->email }}</td>
                    <td>{{ $message->numero }}</td>
                    <td>{{ Str::limit($message->message, 60) }}</td>
                    <td>
                        <a class="text-primary" style="text-decoration: none;" href="{{ route('biens.show', $message->bien->id) }}">
                            Voir le bien
                        </a>
                    </td>

                    <td>
                        <form action="{{ route('backoffice.message.destroy', $message) }}" method="post">
                            @csrf
                            @method("delete")
                            <button class="btn btn-danger btn-delete" type="button">Supprimer</button>
                        </form>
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

    {{ $messages->links('pagination::bootstrap-4') }}
@endsection