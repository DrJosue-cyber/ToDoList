<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>first project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<style>
    .navbar ul li a {
        text-decoration: none;
        color: white;
        margin-left: 10px;
    }
</style>

<body>
    <div class="navbar border-px-2 bg-primary border border-light">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 mx-auto text-white">
                <h1>Bienvenue sur notre page des taches</h1>
            </span>
            <!--             //debut bouton de deconnexion-->
            <!-- Responsive Navigation Menu -->
            <div class="rounded-pill p-2 mt-5" style="background-color: white;">
                <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#deconnexionModal">{{ __('Deconnexion') }}</a>
            </div>
            <!-- xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx -->
            <div class="modal fade" id="deconnexionModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Confirmation</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="content-modal text-center text-decoration-underline rounded-pill" style="color:red">
                                <h5>ATTENTION</h5>
                            </div>
                            Voulez-vous vraiment vous déconnecter ? Cette action est irreversible.
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Non</button>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-danger">Oui</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx -->
            <!-- //fin bouton de deconnexion -->
        </div>
        <ul class="gap-3 d-flex text-white mx-auto" style=" list-style: none;">
            <li class="mm-active">
                <a href="{{route('accueil')}}" class="btn {{ Route::is('accueil') ? 'btn-light text-dark' : 'btn-outline-light' }} border border-0"><b>Accueil</b></a>
            </li>
            <li>
                <a href="{{ route('taches.index') }}" class="btn btn-outline-light border border-0"><b>Liste</b></a>
            </li>
            <li>
                {{-- <a href="{{ route('taches.create') }}" class="btn btn-outline-light border border-0"><b>Ajouer</b></a>
                --}}
            </li>
        </ul>
    </div>

    @yield('content')

    <body>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    </body>

</html>