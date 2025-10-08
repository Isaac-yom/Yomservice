@extends('backoffice.layout')

@section('content')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600&display=swap');
        body {
            background-color: #F4F1F8;
        }
        .text-secondary {
            font-family: "Syne", sans-serif;
        }

        .dashboard-space {
            margin-top: 10vh;
        }
    </style>

    <div class="container">
        <div class="row justify-content-center dashboard-space">
            <h4 class="text-secondary mb-4">Un aperçu rapide</h4>
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Biens</h5>
                        <p class="card-text"> {{ $totalBiens }} biens publiés</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Messages</h5>
                        <p class="card-text">{{ $totalMessages }} messages reçus</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Demandes</h5>
                        <p class="card-text">{{ $totalDemandes }} demandes en attente</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection