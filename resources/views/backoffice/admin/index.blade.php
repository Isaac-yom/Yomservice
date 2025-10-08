@section('page-title', 'Demandes')

@extends('backoffice.layout')

@section('content')

    <style>
        body{
            background-color: #F4F1F8;
        }

        .form-statut {
            appearance: none;
            border: none;
            outline: none;
            color: blue;
        }
    </style>

    <h4 class="text-secondary">La listes des demandes</h4>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
        </div>
    @endif
    <div id="delete-alert" class="alert alert-warning d-none mt-2" role="alert">
        Êtes-vous sûr de vouloir supprimer cette demande ?
        <div class="mt-2">
            <button id="confirm-delete" class="btn btn-danger btn-sm" >Oui, supprimer</button>
            <button id="cancel-delete" class="btn btn-secondary btn-sm">Annuler</button>
        </div>    
    </div>
    <table class="table mt-4 table-responsive table-hover table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Téléphone</th>
                <th>Type de demande</th>
                <th>Message</th>
                <th>Statut</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($properties as $property)
                <tr>
                    <th>{{ $property->id }}</th>
                    <td>{{ $property->name }}</td>
                    <td>{{ $property->prenom }}</td>
                    <td>{{ $property->tel }}</td>
                    <td>{{ $property->type_demande }}</td>
                    <td>{{ Str::limit($property->message, 70) }}</td>
                    <td>
                        <form action="{{ route('backoffice.property.updateStatut', $property->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <select class="form-statut" name="statut" id="statut" onchange="this.form.submit()">
                                <option value="Non traitée" {{ $property->statut == 'Non traitée' ? 'selected' : '' }}>Non traitée</option>
                                <option value="En cours" {{ $property->statut == 'En cours' ? 'selected' : '' }}>En cours</option>
                                <option value="Terminée" {{ $property->statut == 'Terminée' ? 'selected' : '' }}>Terminée</option>
                            </select>
                        </form>
                    </td>
                    <td class="d-flex justify-content-end">
                        <form action="{{ route('backoffice.property.destroy', $property) }}" method="post">
                            @csrf
                            @method("delete")
                            <button type="button"  class="btn btn-danger btn-delete">Supprimer</button>
                        </form>
                    </td>
                </tr>   
            @endforeach
        </tbody>
    </table>

    {{ $properties->links('pagination::bootstrap-4') }}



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



