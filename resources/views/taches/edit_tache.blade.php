@section('titre')
Taches/Editer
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
<form action="{{ route('taches.update', $taches->id) }}" method="POST" class="form-group p-3">
    @csrf
    @method('PUT')
    <div class="title-form" style="text-align: center; color:blue;">
        <h1>Fomulaire de modification des taches</h1>
        <hr>
    </div>
    <fieldset class="border p-3 rounded">
        <legend>Formulaire de modification</legend>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="">Titre</label>
                        <span class="text-danger">*</span>
                        <input class="form-control" name="titre" type="text" placeholder="titre" value="{{ $taches->titre }}" required>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="">Description</label>
                        <span class="text-danger">*</span>
                        <input class="form-control" name="description" type="text" placeholder="description" value="{{ $taches->description }}" required>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Date</label>
                        <input class="form-control" name="date_tache" value="{{ $taches->date_tache }}" type="date">
                    </div>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary rounded-pill btn-outline-light text-whitespace-nowrap btn-block border-px-2">Modifier</button>
        {{-- <a href="{{route('taches.index')}}" class="btn btn-danger rounded-pill btn-outline-light text-whitespace-nowrap btn-block border-px-2">Abandonner</a>
        --}}
        <a href="{{route('taches.index')}}" class="btn btn-secondary rounded-pill btn-outline-light text-whitespace-nowrap btn-block border-px-2">Retour</a>

    </fieldset>
</form>
@endsection
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html> -->