@section('titre')
Taches/Ajouter
@endsection
@extends('main')
@section('content')

@if (session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif
@foreach ($errors->all() as $error)
<li class="alert alert-danger">{{ $error }}</li>

@endforeach
<div class="card shadow mb-4">
    <div
        class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h2 class="m-0 font-weight-bold text-primary">Fomulaire d'ajout des taches</h2>
        <div class="dropdown no-arrow">
            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                
                    <a href="{{route('taches.index')}}" title="Liste"><i class="fas fa-list fa-sm fa-fw text-gray-400"></i></a>
                
            </a>
        </div>
    </div>
    <form action="{{ route('taches.store') }}" method="POST" class="form-group p-3">
        @csrf


<div class="card-body">
        <div class="col-md-12">
            <div class="form-group">
                <!-- <div class="col-sm-6 mb-3 mb-sm-0"> -->
                    <label for="">Titre</label>
                    <span class="text-danger">*</span>
                    <input class="form-control" name="titre" type="text" placeholder="titre" required>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label for="">Description</label>
                    <span class="text-danger">*</span>
                    <input class="form-control" name="description" type="text" placeholder="description" required>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label>Date</label>
                    <input class="form-control" name="date_tache" type="date">
                </div>
            </div>
        </div>
</div>
<button type="submit" class="btn btn-primary rounded-pill btn-outline-light text-whitespace-nowrap btn-block border-px-2">Envoyer</button>
<button type="reset" class="btn btn-danger rounded-pill btn-outline-light text-whitespace-nowrap btn-block border-px-2">Annuler</button>

</form>
</div>
</div>
</div>

@endsection
