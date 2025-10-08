@section('page-title', 'Contacts')

@extends('backoffice.layout')

@section('content')

    <style>
        body {
            background-color: #F4F1F8;
        }
    </style>

    <h4 class="text-secondary">La listes des contacts</h4>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
        </div>
    @endif
    <div id="delete-alert" class="alert alert-warning d-none mt-2" role="alert">
        Êtes-vous sûr de vouloir supprimer ce contact ?
        <div class="mt-2">
            <button id="confirm-delete" class="btn btn-danger btn-sm" >Oui, supprimer</button>
            <button id="cancel-delete" class="btn btn-secondary btn-sm">Annuler</button>
        </div>    
    </div>
    <table class="table mt-4 table-responsive table-hover table-bordered">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Numero de téléphone</th>
                <th>Message</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($options as $option)
                <tr>
                    <td>{{ $option->name }}</td>
                    <td>{{ $option->prenom }}</td>
                    <td>{{ $option->numero }}</td>
                    <td>{{ Str::limit($option->message, 80) }}</td>
                    <td class="d-flex justify-content-end">
                        <form action="{{ route('backoffice.option.destroy', $option) }}" method="post">
                            @csrf
                            @method("delete")
                            <button type="button"  class="btn btn-danger btn-delete">Supprimer</button>
                        </form>
                    </td>
                </tr>   
            @endforeach
        </tbody>
    </table>

    {{ $options->links('pagination::bootstrap-4') }}



    <script>
        const buttons = document.querySelectorAll('.btn-delete');
        const alertBox = document.getElementById('delete-alert');
        const confirmButton = document.getElementById('confirm-delete');
        const cancelButton = document.getElementById('cancel-delete');
           
        let currentForm = null; 

        buttons.forEach(button => {
            button.addEventListener('click', () => {
                currentForm = button.closest('form'); 
                alertBox.classList.remove('d-none');
            });
        });

        confirmButton.addEventListener('click', () => {
            if (currentForm) {
                currentForm.submit();
            }    
        });

        cancelButton.addEventListener('click', () => {
            alertBox.classList.add('d-none');
        });
    </script>    
@endsection



