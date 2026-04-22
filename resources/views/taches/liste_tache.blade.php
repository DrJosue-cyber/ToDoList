@section('titre')
Taches
@endsection

@extends('main')
@section('content')
@if (session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h3 class="m-0 font-weight-bold text-primary">Les taches</h3>
       
        <div class="dropdown no-arrow">
            <!-- <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                
            </a> -->
            
                <a href="{{ route('taches.create') }}" class="btn btn-primary rounded-pill btn-outline-info text-white">
                    <i class="fas fa-plus fa-sm fa-fw text-gray-400"></i>
                    Ajouter
                </a>
        </div>
    </div>
    <div class="card-body">
        <div style="text-align: center;">
            {{-- <a href="{{ route('taches.create') }}" class="btn btn-primary rounded-pill btn-outline-light text-whitespace-nowrap btn-block border-px-2" style="text-align: center;">Ajouter</a>--}}
        </div>

        <table class="table table-bordered table-gray w-100 text-center">
            <thead style="background-color: rgb(51, 105, 242);" class="text-white">
                <tr>
                    <th>#</th>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($taches as $tache)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $tache['titre'] }}</td>
                    <td>{{ $tache['description'] }}</td>
                    <td>
                        <!-- debut boutton modifier statut      data-bs-dismiss est le nom du modal-->
                        <a href="#" data-bs-toggle="modal" title="Changer de statut" data-bs-target="#updateModal{{ $tache->id }}" class="{{ $tache->statut == 1 ? 'bg-success' : 'bg-danger' }} badge btn btn-outline">
                            {{ $tache['statut'] == 1 ? 'Effectuer' : 'Non effectuer' }}
                        </a>
                        <!-- debut boutton modal pour statut -->
                        <div class="modal fade" id="updateModal{{ $tache->id }}" aria-labelledby="updateModalLabel">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="updateModalLabel">Changement de statut</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                    </div>
                                    <div class="modal-body">
                                        Voulez-vous chnager le statut de cette tache?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-outline rounded-pill" data-bs-dismiss="modal">Annuler</button>
                                        <!-- Fin Bouton qui ouvre le modal suppression-->
                                        <!-- Formulaire Laravel pour suppression -->
                                        <form action="{{ route('taches.updateStatut', $tache->id) }}" method="POST">
                                            @csrf
                                            @method('put')
                                            <button type="submit" class="btn btn-danger btn-outline rounded-pill">Changer</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- fin boutton modal pour statut -->
                    </td>
                    <!-- debut boutton suppression de tache -->
                    <td>{{ $tache['date_tache'] }}</td>
                    <td>
                        <a href="{{ route('taches.edit', $tache->id) }}" class="btn btn-primary btn-sm rounded-pill" title="Modifier"><i class="bi bi-pencil"></i></a>
                        <a href="#" class="btn btn-danger btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $tache->id }}" title="Supprimer"><i class="bi bi-trash"></i>
                        </a>
                        <!-- Bouton qui ouvre le modal de suppression -->
                        <div class="modal fade" id="deleteModal{{ $tache->id }}" aria-labelledby="deleteModalLabel">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="deleteModalLabel">Confirmation de suppression</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                    </div>
                                    <div class="modal-body">
                                        Êtes-vous sûr de vouloir supprimer cette tache ? Cette action est irréversible.
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-outline rounded-pill" data-bs-dismiss="modal">Annuler</button>
                                        <!-- Fin Bouton qui ouvre le modal suppression-->
                                        <!-- Formulaire Laravel pour suppression -->
                                        <form action="{{ route('taches.destroy', $tache->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-outline rounded-pill">Confirmer</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>

                    <!-- fin -->
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html> -->